<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::with('parent')
            ->withCount('films')
            ->orderByRaw('COALESCE(parent_id, id), parent_id IS NOT NULL, name')
            ->paginate(20);

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.form', [
            'category' => new Category(),
            'parents' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Category::create($this->validated($request));

        return redirect()->route('admin.categories.index')->with('success', 'Жанр добавлен.');
    }

    public function edit(Category $category): View
    {
        $excluded = $this->descendantIds($category)->push($category->id);

        return view('admin.categories.form', [
            'category' => $category,
            'parents' => Category::whereNotIn('id', $excluded)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $category->update($this->validated($request, $category));

        return redirect()->route('admin.categories.index')->with('success', 'Жанр обновлён.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        // Re-attach child genres to the parent of the removed genre.
        $category->children()->update(['parent_id' => $category->parent_id]);

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Жанр удалён.');
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        $excluded = $category
            ? $this->descendantIds($category)->push($category->id)->all()
            : [];

        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'parent_id' => [
                'nullable', 'integer',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
                Rule::notIn($excluded),
            ],
        ], [
            'parent_id.not_in' => 'Жанр не может быть родителем самого себя или своего потомка.',
        ], [
            'name' => 'Название',
            'parent_id' => 'Родительский жанр',
        ]);
    }

    /**
     * IDs of all nested child categories.
     */
    private function descendantIds(Category $category): Collection
    {
        $childrenByParent = Category::whereNotNull('parent_id')->get(['id', 'parent_id'])->groupBy('parent_id');

        $result = collect();
        $stack = [$category->id];

        while ($stack) {
            $id = array_pop($stack);

            foreach ($childrenByParent->get($id, collect()) as $child) {
                if (! $result->contains($child->id)) {
                    $result->push($child->id);
                    $stack[] = $child->id;
                }
            }
        }

        return $result;
    }
}
