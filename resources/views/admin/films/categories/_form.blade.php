<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Добавить жанр</h3>
    </div>
    <form action="{{ route('admin.films.categories.store', $film) }}" method="POST">
        @csrf
        <div class="card-body">
            @if ($available->isEmpty())
                <p class="text-muted mb-0">Все жанры уже привязаны к фильму.</p>
            @else
                <div class="form-group mb-0">
                    <label for="category_id">Жанр</label>
                    <select id="category_id" name="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                        <option value="">— Выберите жанр —</option>
                        @foreach ($available as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            @endif
        </div>
        @if ($available->isNotEmpty())
            <div class="card-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Добавить</button>
            </div>
        @endif
    </form>
</div>
