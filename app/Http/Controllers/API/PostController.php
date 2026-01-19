<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Controllers\BaseController as BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Post;

class PostController extends BaseController
{
    public function index()
    {
        $data['post']=Post::all();
        return $this->sendResponse($data,'All Post Data');
    }

    public function store(Request $request)
    {
    
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif'
        ]);

        if ($validator->fails()) {
             return $this->sendErrorResponse('validation Error',$validator->errors());
        }

        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('uploads'), $imageName);

        $post = Post::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imageName
        ]);
        return $this->sendResponse($post,'Post created');
    }

    public function show($id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }
            return $this->sendResponse($post,'Single Post');
    }

    public function update(Request $request, $id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif'
        ]);

        if ($validator->fails()) {
            return $this->sendErrorResponse('validation Error',$validator->errors());
        }

        if ($request->hasFile('image')) {
            $path = public_path('uploads');
            if ($post->image && file_exists($path.'/'.$post->image)) {
                unlink($path.'/'.$post->image);
            }

            $imageName = time().'.'.$request->image->extension();
            $request->image->move($path, $imageName);
            $post->image = $imageName;
        }

        $post->update([
            'title' => $request->title,
            'description' => $request->description
        ]);
        return $this->sendResponse($post,'Post updated');
    }

    public function destroy($id)
    {
        $post = Post::find($id);

        if (!$post) {
             return $this->sendErrorResponse('Post Not Found',$validator->errors());
        }

        $path = public_path('uploads');
        if ($post->image && file_exists($path.'/'.$post->image)) {
            unlink($path.'/'.$post->image);
        }

        $post->delete();
         return $this->sendResponse($post,'Post deleted');
    }
}
