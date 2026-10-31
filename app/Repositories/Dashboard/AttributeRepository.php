<?php

namespace App\Repositories\Dashboard;

use App\Models\Attribute;

class AttributeRepository
{
    public function attributes(?string $keyword = null)
    {
        return Attribute::with('values')
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('name->en', 'like', "%{$keyword}%")
                      ->orWhere('name->ar', 'like', "%{$keyword}%");
            })
            ->latest()
            ->paginate(10);
    }

    public function create(array $data): Attribute
    {
        $attribute = Attribute::create([
            'name' => $data['name'],
        ]);

        foreach ($data['values'] as $value) {

            $attribute->values()->create([
                'value' => $value,
            ]);
        }

        return $attribute->load('values');
    }

    public function update(Attribute $attribute, array $data): Attribute
    {
        $attribute->update([
            'name' => $data['name'],
        ]);

        // easiest solution
        $attribute->values()->delete();

        foreach ($data['values'] as $value) {

            $attribute->values()->create([
                'value' => $value,
            ]);
        }

        return $attribute->load('values');
    }

    public function delete(Attribute $attribute): bool
    {
        $attribute->values()->delete();

        return $attribute->delete();
    }
}
