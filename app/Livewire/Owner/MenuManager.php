<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Models\MenuItem;
use App\Models\Category;

#[Layout('layouts.owner')]
#[Title('Menu Manager')]
class MenuManager extends Component
{
    use \Livewire\WithFileUploads;

    public $showModal = false;
    public $editingItem = null;

    // Category Modal Fields
    public $showCategoryModal = false;
    public $category_name = '';
    public $category_description = '';

    // Form fields
    public $category_id;
    public $name = '';
    public $price = 0;
    public $description = '';
    public $image;
    public $existingImage;
    public $preparation_time = 15;
    public $is_veg = true;
    public $is_recommended = false;
    public $availability_status = 'available';

    protected $rules = [
        'category_id' => 'required|exists:categories,id',
        'name' => 'required|min:2|max:255',
        'price' => 'required|numeric|min:0',
        'description' => 'nullable|string|max:1000',
        'image' => 'nullable|image|max:1024', // 1MB Max
        'preparation_time' => 'required|integer|min:1',
        'is_veg' => 'required|boolean',
        'is_recommended' => 'required|boolean',
        'availability_status' => 'required|in:available,out_of_stock',
    ];

    public function openCategoryModal()
    {
        $this->resetCategoryForm();
        $this->showCategoryModal = true;
    }

    public function closeCategoryModal()
    {
        $this->showCategoryModal = false;
        $this->resetCategoryForm();
    }

    public function resetCategoryForm()
    {
        $this->reset(['category_name', 'category_description']);
    }

    public function saveCategory()
    {
        $restaurant = auth()->user()->currentRestaurant();
        
        $this->validate([
            'category_name' => 'required|string|min:2|max:255',
            'category_description' => 'nullable|string|max:500',
        ]);

        $sortOrder = (int)$restaurant->categories()->max('sort_order') + 10;

        $category = Category::create([
            'restaurant_id' => $restaurant->id,
            'name' => $this->category_name,
            'slug' => \Illuminate\Support\Str::slug($this->category_name),
            'description' => $this->category_description,
            'sort_order' => $sortOrder,
            'is_active' => true,
        ]);

        $this->category_id = $category->id; // Auto select newly created category
        $this->closeCategoryModal();
        $this->dispatch('notify', message: "Category '{$category->name}' created successfully!");
    }

    public function toggleAvailability($itemId)
    {
        $restaurant = auth()->user()->currentRestaurant();
        $item = MenuItem::where('restaurant_id', $restaurant->id)->findOrFail($itemId);
        $item->availability_status = $item->availability_status === 'available' ? 'out_of_stock' : 'available';
        $item->save();
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $restaurant = auth()->user()->currentRestaurant();
        $firstCategory = $restaurant->categories()->first();
        if ($firstCategory) {
            $this->category_id = $firstCategory->id;
        }
        $this->showModal = true;
    }

    public function editItem($itemId)
    {
        $restaurant = auth()->user()->currentRestaurant();
        $item = MenuItem::where('restaurant_id', $restaurant->id)->findOrFail($itemId);
        
        $this->editingItem = $item;
        $this->category_id = $item->category_id;
        $this->name = $item->name;
        $this->price = $item->price;
        $this->description = $item->description;
        $this->existingImage = $item->image;
        $this->preparation_time = $item->preparation_time;
        $this->is_veg = (bool)$item->is_veg;
        $this->is_recommended = (bool)$item->is_recommended;
        $this->availability_status = $item->availability_status;

        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset(['category_id', 'name', 'price', 'description', 'image', 'existingImage', 'preparation_time', 'is_veg', 'is_recommended', 'availability_status', 'editingItem']);
        $this->is_veg = true;
        $this->preparation_time = 15;
        $this->availability_status = 'available';
    }

    public function save()
    {
        $this->validate();
        $restaurant = auth()->user()->currentRestaurant();

        $data = [
            'restaurant_id' => $restaurant->id,
            'category_id' => $this->category_id,
            'name' => $this->name,
            'price' => $this->price,
            'description' => $this->description,
            'preparation_time' => $this->preparation_time,
            'is_veg' => $this->is_veg,
            'is_recommended' => $this->is_recommended,
            'availability_status' => $this->availability_status,
        ];

        if ($this->image) {
            $data['image'] = $this->image->store('menu_items', 'public');
        }

        if ($this->editingItem) {
            $this->editingItem->update($data);
        } else {
            MenuItem::create($data);
        }

        $this->closeModal();
        $this->dispatch('notify', message: 'Menu item saved successfully!');
    }

    public function deleteItem($itemId)
    {
        $restaurant = auth()->user()->currentRestaurant();
        $item = MenuItem::where('restaurant_id', $restaurant->id)->findOrFail($itemId);
        $item->delete();
        $this->dispatch('notify', message: 'Menu item deleted successfully!');
    }

    public function render()
    {
        $restaurant = auth()->user()->currentRestaurant();
        
        $categories = $restaurant->categories()
            ->with(['menuItems' => function ($query) {
                $query->orderBy('availability_status', 'asc')->orderBy('name');
            }])
            ->orderBy('sort_order')
            ->get();

        return view('livewire.owner.menu-manager', [
            'categories' => $categories,
            'allCategories' => $restaurant->categories()->orderBy('sort_order')->get(),
        ]);
    }
}
