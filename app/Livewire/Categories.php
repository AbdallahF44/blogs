<?php

namespace App\Livewire;

use Mary\Traits\Toast;
use Livewire\Component;
use App\Models\Category;
use Livewire\Attributes\Title;
use Illuminate\Routing\Redirector;

#[Title('Categories')]
class Categories extends Component
{
    use Toast;
    public $search = '';
    public $name;
    public $edit_category_name, $edit_category_id, $confirmingUpdate;
    public $delete_category_id, $confirmingDelete;

    public array $sortBy = ['column' => 'created_at', 'direction' => 'desc'];
    public function create()
    {
        $this->validate(rules: [
            'name' => 'required|string|min:2|max:30',
        ]);
        Category::create([
            'name' => $this->name,
        ]);
        $this->reset();
        $this->success(title: 'Category Created!', position: 'toast-top');
    }
    public function edit(Category $category): void
    {
        $this->edit_category_id = $category->id;
        $this->edit_category_name = $category->name;
        $this->confirmingUpdate = true;
    }
    public function update(): void
    {
        $this->validate(rules: [
            'edit_category_name' =>  'required|string|min:2|max:30',
        ]);

        $category = Category::findOrFail(id: $this->edit_category_id);
        $category->name = $this->edit_category_name;

        $category->save();
        $this->reset();
        $this->success(title: 'Category Updated!', position: 'toast-top');
    }
    public function confirmDelete($id)
    {
        $this->delete_category_id = $id;
        $this->confirmingDelete = true;
    }

    public function delete(): void
    {
        try {
            // 1. اجلب المستخدم أولاً
            $category = Category::findOrFail($this->delete_category_id);

            // 2. نفّذ الحذف
            $category->posts()->delete();
            $category->delete();

            // 3. أغلق المودال وامسح البيانات
            $this->confirmingDelete = false;
            $this->delete_category_id = null;

            // 4. أظهر رسالة نجاح
            $this->success("Category Deleted!", 'All Good!', 'toast-top');
        } catch (\Exception $e) {
            $this->error('Failed!' . $e->getMessage());
            $this->warning("Faild to delete category!" . $e->getMessage(), 'Something happend!', 'toast-top');
        }
    }
    public function categories()
    {
        return Category::query()
            ->where('name', 'like', '%' . $this->search . '%')
            ->orderBy($this->sortBy['column'], $this->sortBy['direction'])
            ->paginate(5)
        ;
    }

    public function render()
    {
        $headers = [
            ['key' => 'id', 'label' => '#'],
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'posts', 'label' => 'No. of Posts'],
            ['key' => 'created_at', 'label' => 'Date', 'format' => ['date', 'd/m/Y']],
            ['key' => 'actions', 'label' => 'Actions'], // عمود جديد للأزرار

        ];
        return view('livewire.categories', [
            'headers' => $headers,
            'categories' => $this->categories(),
        ]);
    }
}
