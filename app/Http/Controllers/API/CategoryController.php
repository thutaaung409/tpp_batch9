<?php

namespace App\Http\Controllers\API;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\API\BaseController;

class CategoryController extends BaseController
{
    public function index()
{
    $categories=Category::get();
    $result = CategoryResource::collection($categories);
    return $this->success($result, "Category retrieved Successfully", 200);
}
 public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'image' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->error("Validation Error", $validator->errors(), 422);
        }

        if ($request->hasFile('image'))
        {
            $imageName = time() . '.' . $request->image->extension();

            $request->image->move(public_path('categoryImages'), $imageName);
        }

        $category = Category::create([
            'name' => $request->name,
            'image' => $imageName,
        ]);


        return $this->success($category, "Category created successfully", 201);
    }

    public function show($id)
    {
        $category = $this->categoryRepository->show($id);

        $result = new CategoryResource($category);

        return $this->success($result, "Category Show Successfully", 200);
    }


     public function update(Request $request, $id)
    {
        $category =$this->categoryRepository->show($id);

        if (!$category) {
            return $this->error("Category not found", [], 404);
        }

        $validation = Validator::make($request->all(), [
            'name'  => 'required|string',
            'image' => 'nullable|image',
        ]);

        if ($validation->fails()) {
            return $this->error("Validation Error", $validation->errors(), 422);
        }

        $category->name = $request->name;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('categoryImages'), $imageName);
            $category->image = $imageName;
        }

        $category->save();
        return $this->success($category, "Category updated successfully", 200);
    }


     public function delete($id){
        $category =$this->categoryRepository->show($id);
        if (!$category) {
            return $this->error("Category not found to delete", [], 404);
        }

        $category->delete();
        return $this->success($category, "Successfully Delete Category Data", 200);


    }
}
