<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Post;
use Mary\Traits\Toast;
use App\Models\Comment;
use Livewire\Component;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Features\SupportFileUploads\WithFileUploads;

#[Layout('main')]
class PostPreview extends Component
{
    use Toast, WithFileUploads;
    public $post;
    public $editOrCreateCommentId;
    public $editOrCreateUserId;
    public $edit_post_id;
    public $edit_post_title;
    public $image;
    public $editPostImage;
    public $edit_post_user_id;
    public $edit_post_body;
    public $edit_post_category;
    public $confirmingUpdate = false;
    public $newComment = [];
    public $categories;
    public function mount($slug)
    {

        $this->newComment = [];
        $post = Post::where('slug', $slug)->first();

        if (! $post) {
            session()->flash('not-found-post');
            redirect()->route('postsList');
        }
        $this->post = $post;
    }
    public function loadData($id)
    {
        $this->newComment = [];
        $post = Post::where(column: 'id', operator: $id)->first();
        if (!$post) {
            session()->flash('not-found-post');
            redirect()->route('postsList');
        }
        $this->post = $post;
        // dump($post);
    }
    public function editComment(Comment $comment)
    {
        // dump($comment);
        if (Auth::user()) {
            if (Auth::id() === $comment->user->id or Auth::user()->can('edit comment')) {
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
    }
    public function edit(): void
    {
        $this->edit_post_user_id = $this->post->user->id;
        $this->edit_post_id = $this->post->id;
        $this->edit_post_title = $this->post->title;
        $this->editPostImage = $this->post->image;
        $this->edit_post_body = $this->post->body;
        $this->edit_post_category = $this->post->category;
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

        // لو حاب تتأكد من تفرد الـ slug:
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
        $this->loadData($this->edit_post_id);
        $this->reset([
            'edit_post_id',
            'edit_post_title',
            'editPostImage',
            'edit_post_body',
            'confirmingUpdate',
            'image',
        ]);
        $this->success('Post Updated!', position: 'toast-top');
    }
    public function delete()
    {
        try {
            // 1. اجلب المستخدم أولاً
            $post = Post::findOrFail($this->edit_post_id);
            $user = $post->user->name;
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
            return redirect()->route('profile', [$user])->with('deleted');
        } catch (\Exception $e) {
            $this->error('Failed!' . $e->getMessage());
            $this->warning("Faild to delete post!", 'Something happend!', 'toast-top');
        }
    }

    public function render()
    {
        $post = Post::where(column: 'id', operator: $this->post->id)->first();
        if (!$post) {
            session()->flash('not-found-post');
            redirect()->route('postsList');
        }
        $this->categories = Category::all();

        return view('livewire.post-preview')->title($this->post->title ?? '');
    }
}
