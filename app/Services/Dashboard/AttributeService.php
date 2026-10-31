<?php

namespace App\Services\Dashboard;

use App\Models\Attribute;
use App\Repositories\Dashboard\AttributeRepository;

class AttributeService
{
    public function __construct(
        protected AttributeRepository $attributeRepository
    ) {}

    public function attributes(?string $keyword = null)
    {
        return $this->attributeRepository->attributes($keyword);
    }

    public function create(array $data)
    {
        return $this->attributeRepository->create($data);
    }

    public function update(Attribute $attribute, array $data)
    {
        return $this->attributeRepository->update($attribute, $data);
    }

    public function delete(Attribute $attribute)
    {
        return $this->attributeRepository->delete($attribute);
    }
}
