<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\AttributeRequest;
use App\Models\Attribute;
use App\Services\Dashboard\AttributeService;

class AttributeController extends Controller
{
    public function __construct(
        protected AttributeService $attributeService
    ) {
        $this->middleware('can:attributes');
    }

    public function index()
    {
        $keyword = request('keyword');

        $attributes = $this->attributeService->attributes($keyword);

        return view(
            'dashboard.attributes.index',
            compact('attributes', 'keyword')
        );
    }

    public function store(AttributeRequest $request)
    {
        try {

            $attribute = $this->attributeService->create(
                $request->validated()
            );

            return response()->json([
                'status' => true,
                'message' => __('dashboard.success_msg'),
                'attribute' => $attribute->load('values'),
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ], 500);
        }
    }

    public function edit(Attribute $attribute)
    {
        return response()->json([
            'status' => true,
            'attribute' => $attribute->load('values'),
        ]);
    }

    public function update(AttributeRequest $request, Attribute $attribute)
    {
        try {

            $attribute = $this->attributeService->update(
                $attribute,
                $request->validated()
            );

            return response()->json([
                'status' => true,
                'message' => __('dashboard.success_msg'),
                'attribute' => $attribute,
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => __('dashboard.error_msg'),
            ], 500);
        }
    }

    public function destroy(Attribute $attribute)
    {
        try {

            $this->attributeService->delete($attribute);

            return response()->json([
                'status' => true,
                'message' => __('dashboard.success_msg'),
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => __('dashboard.error_msg'),
            ], 500);
        }
    }
}
