<?php

namespace App\Livewire;

use Mary\Traits\Toast;
use App\Models\Comment;
use Livewire\Component;
use Livewire\Attributes\Title;

#[Title('Comments')]
class Comments extends Component
{
    use Toast;
    public $search = '';
    public $edit_comment_id;
    public $edit_comment_user;
    public $edit_comment_post;
    public $edit_comment_body;
    public $confirmingUpdate;
    public $delete_comment_id;
    public $commentInShow;
    public $show_comment_body;
    public $showComment = false;
    public $confirmingDelete;

    public array $sortBy = ['column' => 'created_at', 'direction' => 'desc'];
    public function edit(Comment $comment): void
    {
        $this->edit_comment_id = $comment->id;
        $this->edit_comment_post = $comment->title;
        $this->edit_comment_user = $comment->user->name;
        $this->edit_comment_body = $comment->body;
        $this->confirmingUpdate = true;
    }
    public function update(): void
    {
        $this->validate(rules: [
            'edit_comment_body' => 'required|string|min:10|max:1000',
        ]);

        $comment = Comment::findOrFail(id: $this->edit_comment_id);
        $comment->body = $this->edit_comment_body;

        $comment->save();
        $this->reset();
        $this->success(title: 'Comment Updated!', position: 'toast-top');
    }
    public function show(Comment $comment)
    {
        $this->commentInShow = $comment;
        $this->show_comment_body = $comment->body;
        $this->showComment = true;
    }
    public function confirmDelete($id)
    {
        $this->delete_comment_id = $id;
        $this->confirmingDelete = true;
    }

    public function delete(): void
    {
        try {
            // 1. اجلب المستخدم أولاً
            $comment = Comment::findOrFail($this->delete_comment_id);

            // 2. نفّذ الحذف
            $comment->delete();

            // 3. أغلق المودال وامسح البيانات
            $this->confirmingDelete = false;
            $this->delete_comment_id = null;

            // 4. أظهر رسالة نجاح
            $this->success("Comment Deleted!", 'All Good!', 'toast-top');
        } catch (\Exception $e) {
            $this->error('Failed!' . $e->getMessage());
            $this->warning("Faild to delete comment!", 'Something happend!', 'toast-top');
        }
    }
    public function comments()
    {
        return Comment::query()
            ->where('body', 'like', '%' . $this->search . '%')
            ->orderBy($this->sortBy['column'], $this->sortBy['direction'])
            ->paginate(5)
        ;
    }

    public function render()
    {
        $headers = [
            ['key' => 'id', 'label' => '#'],
            ['key' => 'user', 'label' => 'User'],
            ['key' => 'post', 'label' => 'Post'],
            ['key' => 'body', 'label' => 'Body'],
            ['key' => 'created_at', 'label' => 'Date', 'format' => ['date', 'd/m/Y']],
            ['key' => 'actions', 'label' => 'Actions'], // عمود جديد للأزرار

        ];
        return view('livewire.comments', [
            'headers' => $headers,
            'comments' => $this->comments(),
        ]);
    }
}
