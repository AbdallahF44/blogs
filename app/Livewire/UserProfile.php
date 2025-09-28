<?php

namespace App\Livewire;

use App\Models\Post;
use App\Models\User;
use Mary\Traits\Toast;
use App\Models\Comment;
use Livewire\Component;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Livewire\Attributes\Url;
use Livewire\Attributes\Title;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Livewire\Features\SupportFileUploads\WithFileUploads;

#[Layout('main')]
class UserProfile extends Component
{
    use Toast, WithFileUploads;
    public bool $open = false;

    public $user;
    public $category;
    #[Url('category')]
    public $selectedCategory;
    public $newComment = [];
    public $all_comments = [];
    public Post $selected_post;
    public $showAllComments = false;
    public $editOrCreateCommentId;
    public $editOrCreateUserId;
    public $show_post_user;
    public $show_post_title;
    public $show_post_body;
    public $title, $body, $image, $categoryCreate;
    public $edit_post_id;
    public $edit_post_user_id;
    public $edit_post_title;
    public $editPostImage;
    public $edit_post_body;
    public $edit_post_category;
    public $edit_user_id;
    public $edit_user_name;
    public $edit_user_image;
    public $edit_user_email;
    public $old_password;
    public $password;
    public $password_confirmation;
    public $msg_error;
    public $changePasswordModal = false;
    public $changeNameEmailModal = false;
    public $confirmingUpdate = false;
    public $changePhotoModal = false;

    public function mount($user, Request $request)
    {
        $this->selectedCategory = $request->category ?? null;
        if ($this->selectedCategory) {
            $cate = Category::where('name', $this->selectedCategory)->first('id');
            $this->category = $cate->id ?? "";
        }
        $this->newComment = [];
        $this->loadData($user);
    }
    public function loadData($user)
    {
        if ($this->category) {
            $cate = Category::find($this->category);
            $this->selectedCategory = $cate->name;
        }
        $user = User::where('name', $user)->first();

        if (! $user) {
            session()->flash('not-found');
            redirect()->route('postsList');
        }
        $this->user = $user;
    }
    public function create(): void
    {
        $validatedData = $this->validate(rules: [
            'title' => 'required|string|min:4|max:100',
            'body' => 'required|string|min:10|max:1000',
            'categoryCreate' => 'required',
            'image' => ['nullable', 'image'],
        ]);
        $slug = Str::slug($this->title);

        // لو حاب تتأكد من تفرد الـ slug:
        $originalSlug = $slug;
        $count = 1;
        while (Post::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }
        if ($this->image) {
            $validatedData['image'] = $this->image->store('posts', 'public');
        }

        Post::create([
            'title' => $this->title,
            'slug' => $slug,
            'body' => $this->body,
            'image' => $validatedData['image'],
            'user_id' => Auth::id(),
            'category_id' => $this->categoryCreate['id']
        ]);

        $this->reset(['title', 'body', 'image', 'categoryCreate', 'open']);
        $this->success('Post Created!', position: 'toast-top');
        $this->loadData($this->user->name);
    }
    public function selectCategoryForCreata($category)
    {

        $this->categoryCreate = $category;
        // dump($this->categoryCreate);
    }
    public function addComment($postId)
    {
        $this->validate([
            'newComment.' . $postId => 'required|string|max:500',
        ]);
        $a = Comment::updateOrCreate(
            ['id' => $this->editOrCreateCommentId],
            [
                'post_id' => $postId,
                'user_id' => $this->editOrCreateUserId ?? Auth::id(),
                'body' => $this->newComment[$postId],
            ]
        );
        // dump($a);

        $this->newComment[$postId] = '';
        $this->reset(['editOrCreateUserId', 'editOrCreateCommentId']);
        $this->success(title: 'Comment Published!', position: 'toast-top');
        $this->loadData($this->user->name);
    }
    public function editComment(Comment $comment)
    {
        // dump($comment);
        if (Auth::user()) {
            if (Auth::id() === $comment->user->id or Auth::user()->can('edit comment')) {
                $this->showAllComments = false;
                $this->editOrCreateCommentId = $comment->id;
                $this->editOrCreateUserId = $comment->user->id;
                $this->newComment[$comment->post->id] = $comment->body;
                // dump($this->newComment);
                // dump($comm);
            } else
                $this->warning(title: 'You cannot edit this comment!', position: 'toast-top');
        } else
            $this->warning(title: 'Login before edit this comment!', position: 'toast-top');
    }

    public function openAllCommentsModal(Post $post)
    {
        $this->selected_post = $post;
        $this->all_comments = $post->comments()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(callback: function ($comment) {
                return [
                    'id' => $comment->id,
                    'body' => $comment->body,
                    'user' => $comment->user->name,
                    'created_at' => $comment->created_at,
                ];
            })
            ->toArray();
        $this->show_post_user = $post->user->name;
        $this->show_post_title = $post->title;
        $this->show_post_body = $post->body;
        $this->showAllComments = true;
    }
    public function openChangePhotoModal()
    {
        // $this->edit_user_id = $this->user->id;
        // $this->edit_user_name = $this->user->name;
        $this->edit_user_image = $this->user->image;
        $this->changePhotoModal = true;
    }
    public function updatePhoto()
    {
        $this->validate(rules: [
            'image' => ['nullable', 'image'],
        ]);
        $user = User::findOrFail(id: $this->user->id);
        if ($this->image) {
            $validatedData['image'] = $this->image->store('users', 'public');
            $user->image = $validatedData['image'];
        }
        // dump('a');
        $user->save();
        $this->reset([
            'edit_user_id',
            'edit_user_name',
            'edit_user_image',
            'changePhotoModal',
            'image',
        ]);
        $this->success('User profile image Updated!', position: 'toast-top');
        $this->loadData($this->user->name);
    }
    public function openChangeNameEmailModal()
    {
        $this->edit_user_name = $this->user->name;
        $this->edit_user_email = $this->user->email;
        $this->changeNameEmailModal = true;
    }


    public function updateNameAndEmail()
    {
        $this->validate(rules: [
            'edit_user_name' => 'required|string|max:255',
            'edit_user_email' => 'required|email|unique:users,email,' . $this->edit_user_id,

        ]);
        $user = User::findOrFail(id: $this->user->id);
        $user->name = $this->edit_user_name;
        $user->email = $this->edit_user_email;

        $user->save();
        $this->reset([
            'edit_user_name',
            'edit_user_email',
            'changeNameEmailModal',
        ]);
        $this->success('User profile image Updated!', position: 'toast-top');
        $this->loadData($this->user->name);
    }
    public function openChangePasswordModal()
    {
        $this->changePasswordModal = true;
    }
    public function updatePassword()
    {
        $this->msg_error = '';
        $this->validate(rules: [
            'old_password' => 'required|string|min:6',
            'password' => 'required|min:6|confirmed',
        ]);
        if (Auth::attempt(['email' => $this->user->email, 'password' => $this->old_password])) {
            $user = User::findOrFail(id: $this->user->id);
            $user->password = bcrypt($this->password);
            $user->save();
            $this->reset([
                'old_password',
                'password',
                'password_confirmation',
                'changePasswordModal',
            ]);
            $this->success('User Password Updated!', position: 'toast-top');
            $this->loadData($this->user->name);
        } else  $this->msg_error = 'The old password is wrong!';
    }
    public function setCategory($categoryId)
    {
        $this->category = $categoryId;
        $this->loadData($this->user->name);
    }
    public function selectCategoryForFillter($category)
    {
        if ($category === 0) {
            $this->reset(['category', 'selectedCategory']);
        } else
            $this->category = $category;
        $this->loadData($this->user->name);
        // dump($this->category);
    }
    public function edit(Post $post): void
    {
        // dump($post);
        $this->edit_post_user_id = $post->user->id;
        $this->edit_post_id = $post->id;
        $this->edit_post_title = $post->title;
        $this->editPostImage = $post->image;
        $this->edit_post_body = $post->body;
        $this->edit_post_category = $post->category;
        $this->confirmingUpdate = true;
        // dump(vars: $this->edit_post_category);
    }
    public function selectCategoryForEdit(Category $category)
    {
        $this->edit_post_category = $category;
        // dump($category);
    }
    public function update(): void
    {
        $this->validate(rules: [
            'edit_post_title' => 'required|string|min:4|max:100',
            'edit_post_body' => 'required|string|min:10|max:1000',
            'edit_post_category' => 'required',
            'image' => ['nullable', 'image'],
        ]);
        $post = Post::findOrFail(id: $this->edit_post_id);
        if ($this->image) {
            $validatedData['image'] = $this->image->store('posts', 'public');
            $post->image = $validatedData['image'];
        } else {
            $post->image = $this->editPostImage;
        }
        $slug = Str::slug($this->edit_post_title);

        $originalSlug = $slug;
        $count = 1;
        while (Post::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }
        $post->slug = $slug;
        $post->title = $this->edit_post_title;
        $post->body = $this->edit_post_body;
        $post->category_id = $this->edit_post_category->id;

        $post->save();
        $this->reset([
            'edit_post_id',
            'edit_post_title',
            'editPostImage',
            'edit_post_body',
            'confirmingUpdate',
            'image',
        ]);
        $this->success('Post Updated!', position: 'toast-top');
        $this->loadData($this->user->name);
    }
    public function delete(): void
    {
        try {
            // 1. اجلب المستخدم أولاً
            $post = Post::findOrFail($this->edit_post_id);

            // 2. نفّذ الحذف
            $post->comments()->delete();
            $post->delete();

            $this->reset([
                'edit_post_id',
                'edit_post_title',
                'editPostImage',
                'edit_post_body',
                'confirmingUpdate',
                'image',
            ]);

            // 4. أظهر رسالة نجاح
            $this->success("Post Deleted!", 'All Good!', 'toast-top');
            $this->loadData($this->user->name);
        } catch (\Exception $e) {
            $this->error('Failed!' . $e->getMessage());
            $this->warning("Faild to delete post!", 'Something happend!', 'toast-top');
        }
    }
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
    public function render()
    {
        return view(
            'livewire.user-profile',
            [
                'categories' => Category::all(),
            ]
        )->title($this->user->name);
    }
}
