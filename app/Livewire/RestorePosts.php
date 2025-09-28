<?php

namespace App\Livewire;

use App\Models\Post;
use Mary\Traits\Toast;
use Livewire\Component;
use App\Models\Category;
use Livewire\Attributes\Title;

#[Title('Restore Posts')]
class RestorePosts extends Component
{
    use Toast;
    public $search = '';
    public $post;
    public $selectedCategoryName = null;
    public $show_post_user;
    public $show_post_title;
    public $show_post_image;
    public $show_post_body;
    public $show_post_comments = [];
    public $showingPost = false;
    public $delete_post_id;
    public $confirmingDelete = false;
    public $confirmingRestoreAll = false;
    public array $sortBy = ['column' => 'deleted_at', 'direction' => 'desc'];
    public $selectedCategory = null;
    public $categories = [];
    public $posts = [];
    public $restore_post_id;
    public $confirmingRestore = false;

    public function mount()
    {
        $this->categories = Category::all();
        $this->loadPosts();
    }
    public function updatedSearch()
    {
        $this->loadPosts();
    }
    public function selectCategory($category)
    {
        if ($category === 0)
            $this->reset(['selectedCategory', 'selectedCategoryName']);
        // dump($category);
        $this->selectedCategoryName = Category::where('id', $category['id'])->first()->name;
        // dump($this->selectedCategoryName, $category);
        $this->selectedCategory = $category;
        $this->loadPosts();
    }
    public function confirmRestore($postID)
    {
        $this->restore_post_id = $postID;
        $this->confirmingRestore = true;
    }
    public function restore(): void
    {
        try {

            $post = Post::withTrashed()->findOrFail($this->restore_post_id);
            $post->restore();
            $post->comments()->withTrashed()->restore();

            $this->confirmingRestore = false;
            $this->restore_post_id = null;

            // 4. أظهر رسالة نجاح
            $this->success("Post Restored!", 'All Good!', 'toast-top');
            $this->loadPosts();
        } catch (\Exception $e) {
            $this->error('Failed!' . $e->getMessage());
            $this->warning("Faild to restore post!", 'Something happend!', 'toast-top');
        }
    }
    public function show($postID): void
    {
        $post = Post::withTrashed()->findOrFail($postID);
        $this->post = $post;
        $this->show_post_title = $post->title;
        $this->show_post_body = $post->body;
        $this->show_post_image = $post->image;
        $this->show_post_user = $post->user->name;

        // جلب التعليقات المرتبطة مع اسم المستخدم
        $this->show_post_comments = $post->comments()->withTrashed()
            ->with('user')
            ->get()
            ->map(function ($comment) {
                return [
                    'body' => $comment->body,
                    'user' => $comment->user->name,
                    'created_at' => $comment->created_at,
                ];
            })
            ->toArray();
        // dump($this->show_post_comments);

        $this->showingPost = true;
    }
    public function confirmDelete($id)
    {
        $this->delete_post_id = $id;
        $this->confirmingDelete = true;
    }

    public function delete(): void
    {
        try {
            // 1. اجلب المستخدم أولاً
            $post = Post::withTrashed()->where('id', $this->delete_post_id)->firstOrFail();
            // dump($post);
            // 2. نفّذ الحذف
            $post->comments()->withTrashed()->forceDelete();
            $post->forceDelete();

            // 3. أغلق المودال وامسح البيانات
            $this->confirmingDelete = false;
            $this->delete_post_id = null;

            // 4. أظهر رسالة نجاح
            $this->success("Post Deleted Permanently!", 'All Good!', 'toast-top');
            $this->loadPosts();
        } catch (\Exception $e) {
            $this->error('Failed!' . $e->getMessage());
            $this->warning("Faild to delete post!", 'Something happend!', 'toast-top');
        }
    }
    public function restoreAllPosts(): void
    {
        try {
            $posts = Post::onlyTrashed()->with([
                'comments' => function ($q) {
                    $q->onlyTrashed();
                }
            ])->get();

            foreach ($posts as $post) {
                $post->restore();

                $post->comments()->onlyTrashed()->restore();
            }

            $this->confirmingRestoreAll = false;

            $this->success("Deleted Posts Published again!", 'All Good!', 'toast-top');
            $this->reset();
            $this->loadPosts();
        } catch (\Exception $e) {
            $this->error('Failed!' . $e->getMessage());
            $this->warning("Faild to delete post!", 'Something happend!', 'toast-top');
        }
    }
    public function loadPosts()
    {
        $query = Post::query()->with('category', 'user');
        if ($this->selectedCategory) {
            $query->where('category_id', $this->selectedCategory);
        }

        if ($this->search) {
            $query->where('title', 'like', '%' . $this->search . '%');
        }
        $query->orderBy($this->sortBy['column'], $this->sortBy['direction']);

        $this->posts = $query->onlyTrashed()->get();
    }
    public function render()
    {
        $this->loadPosts();
        $headers = [
            ['key' => 'id', 'label' => '#'],
            ['key' => 'title', 'label' => 'Title'],
            ['key' => 'category', 'label' => 'Category'],
            ['key' => 'user', 'label' => 'User Name'],
            ['key' => 'deleted_at', 'label' => 'Deleted Date'],
            ['key' => 'actions', 'label' => 'Actions'],

        ];
        return view('livewire.restore-posts', [
            'headers' => $headers,
            'posts' => $this->posts,
        ]);
    }
}
