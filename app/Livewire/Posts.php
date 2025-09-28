<?php

namespace App\Livewire;

use App\Models\Post;
use Mary\Traits\Toast;
use Livewire\Component;
use App\Models\Category;
use Psy\VarDumper\Dumper;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\Auth;
use Livewire\Features\SupportFileUploads\WithFileUploads;

#[Title('Posts')]
class Posts extends Component
{
    use Toast, WithFileUploads;
    public $search = '';
    public $title;
    public $body;
    public $image;
    public $edit_post_id;
    public $edit_post_title;
    public $editPostImage;
    public $edit_post_user_id;
    public $edit_post_body;
    public $edit_post_category;
    public $confirmingUpdate = false;
    public $delete_post_id;
    public $confirmingDelete = false;
    public $showingPost = false;
    public $createPost = false;
    public $post;
    public $show_post_user;
    public $show_post_title;
    public $show_post_image;
    public $show_post_body;
    public $show_post_comments = [];
    public array $sortBy = ['column' => 'created_at', 'direction' => 'desc'];
    public $selectedCategory = null;
    public $categories = [];
    public $categoryCreate;
    public $posts = [];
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
            $this->reset('selectedCategory');
        $this->selectedCategory = $category;
        $this->loadPosts();
    }
    public function selectCategoryForCreata($category)
    {

        $this->categoryCreate = $category;
        // dump($this->categoryCreate);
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

        $this->reset(['title', 'body', 'categoryCreate', 'createPost']);
        $this->success('Post Created!', position: 'toast-top');
        $this->loadPosts();
    }
    public function show(Post $post): void
    {
        $this->post = $post;
        $this->show_post_title = $post->title;
        $this->show_post_body = $post->body;
        $this->show_post_image = $post->image;
        $this->show_post_user = $post->user->name;

        // جلب التعليقات المرتبطة مع اسم المستخدم
        $this->show_post_comments = $post->comments()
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

        $this->showingPost = true;
    }

    public function edit(Post $post): void
    {
        $this->edit_post_user_id = $post->user->id;
        $this->edit_post_id = $post->id;
        $this->edit_post_title = $post->title;
        $this->editPostImage = $post->image;
        $this->edit_post_body = $post->body;
        $this->edit_post_category = $post->category;
        $this->confirmingUpdate = true;
        // dump(vars: $this->editPostImage);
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
        $post->title = $this->edit_post_title;
        $slug = Str::slug($this->edit_post_title);

        // لو حاب تتأكد من تفرد الـ slug:
        $originalSlug = $slug;
        $count = 1;
        while (Post::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }
        $post->slug = $slug;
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
        $this->loadPosts();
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
            $post = Post::findOrFail($this->delete_post_id);

            // 2. نفّذ الحذف
            $post->comments()->delete();
            $post->delete();

            // 3. أغلق المودال وامسح البيانات
            $this->confirmingDelete = false;
            $this->delete_post_id = null;

            // 4. أظهر رسالة نجاح
            $this->success("Post Deleted!", 'All Good!', 'toast-top');
            $this->loadPosts();
        } catch (\Exception $e) {
            $this->error('Failed!' . $e->getMessage());
            $this->warning("Faild to delete post!", 'Something happend!', 'toast-top');
        }
    }
    public function loadPosts()
    {
        $query = Post::query()->with('category', 'user');
        // dump($this->selectedCategory);
        if ($this->selectedCategory) {
            $query->where('category_id', $this->selectedCategory);
        }

        if ($this->search) {
            $query->where('title', 'like', '%' . $this->search . '%');
        }
        $query->orderBy($this->sortBy['column'], $this->sortBy['direction']);
        $this->posts = $query->get();
    }
    // public function posts()
    // {
    //     return Post::query()
    //         ->where('title', 'like', '%' . $this->search . '%')->orWhere('body', 'like', '%' . $this->search . '%')
    //         ->orderBy($this->sortBy['column'], $this->sortBy['direction'])
    //         ->paginate(5)

    //     ;
    // }
    public function deletedPosts()
    {
        if (Auth::user()->can('restore posts'))
            return redirect()->route('restore-posts');
        $this->error('You cannot restore posts!', position: 'toast-top');
    }

    public function render()
    {
        $this->loadPosts();
        $headers = [
            ['key' => 'id', 'label' => '#'],
            ['key' => 'title', 'label' => 'Title'],
            ['key' => 'category', 'label' => 'Category'],
            ['key' => 'user', 'label' => 'User Name'],
            ['key' => 'created_at', 'label' => 'Date'],
            ['key' => 'actions', 'label' => 'Actions'],

        ];
        return view('livewire.posts', [
            'headers' => $headers,
            'posts' => $this->posts,
        ]);
    }
}
