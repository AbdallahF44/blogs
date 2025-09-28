<?php

namespace App\Livewire;

use App\Models\Post;
use Mary\Traits\Toast;
use App\Models\Comment;
use Livewire\Component;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Livewire\Attributes\Url;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Livewire\Features\SupportFileUploads\WithFileUploads;

#[Layout('main')]
class PostsList extends Component
{
    use Toast, WithFileUploads;
    public bool $open = false;
    public $isPolling = false;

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
    public $edit_post_user_id;

    public $edit_post_id;
    public $edit_post_title;
    public $editPostImage;
    public $edit_post_body;
    public $edit_post_category;
    public $confirmingUpdate;
    public $posts;
    public $title, $body, $image, $categoryCreate;

    public function mount(Request $request)
    {
        $this->selectedCategory = $request->category ?? null;
        if ($this->selectedCategory) {
            $cate = Category::where('name', $this->selectedCategory)->first('id');
            $this->category = $cate->id ?? "";
        }
        $this->newComment = [];
        $this->loadData();
    }
    public function loadData()
    {
        if ($this->category) {
            $cate = Category::find($this->category);
            $this->selectedCategory = $cate->name;
            // dump($this->selectedCategory, $this->category);
        }
        // dump($this->selectedCategory);
        $this->posts = Post::with([
            'user',
            'comments.user' => function ($query) {
                $query->orderBy('created_at', 'desc');
            },
        ])
            ->when($this->category, fn($q) => $q->where('category_id', $this->category))
            ->latest()
            ->get();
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
        $this->loadData();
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
        session()->flash('created');
        $this->dispatch('close-create');
        $this->loadData();
    }
    public function editComment(Comment $comment)
    {
        // dump(Auth::user());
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
    public function setCategory($categoryId)
    {
        $this->category = $categoryId;
        $this->loadData();
    }
    public function selectCategoryForFillter($category)
    {

        if ($category === 0) {
            $this->reset(['category', 'selectedCategory']);
        } else
            $this->category = $category;
        $this->loadData();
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
        $this->loadData();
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
            $this->loadData();
        } catch (\Exception $e) {
            $this->error('Failed!' . $e->getMessage());
            $this->warning("Faild to delete post!", 'Something happend!', 'toast-top');
        }
    }
    public function render()
    {
        $this->loadData();
        return view('livewire.posts-list', [
            'posts' => $this->posts,
            'categories' => Category::all()
        ]);
    }
}
