<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\API\BaseController as BaseController;



class PostController extends BaseController
{
            /**
             * Display a listing of the resource.
             */
            public function index()
            {
                
                    $posts = Post::all();
                    return $this->sendMessage($posts, 'Posts retrieved successfully', 200);

            }

            /**
             * Store a newly created resource in storage.
             */
            public function store(Request $request)
            {
                $validateUser = Validator::make($request->all(), [
                    'title' => 'required',
                    'content' => 'required',
                    'description' => 'required',
                    'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
                ]);

                if ($validateUser->fails()) {
                    return $this->sendError('Validation error', $validateUser->errors(), 422);
                }
                $img = $request->file('image');
                $imageName = time() . '.' . $img->getClientOriginalExtension();
                $img->move(public_path().'/uploads/', $imageName);
                $post = Post::create([
                    'title' => $request->title,
                    'content' => $request->content,
                    'description' => $request->description,
                    'image' => $imageName
                ]);

                return $this->sendMessage($post, 'Post created successfully', 200);
            }

            /**
             * Display the specified resource.
             */
            public function show(string $id)
            {
                 $post['post'] = Post::select(
                            'id', 
                            'title',
                            'description',
                            'image'
                      )->where('id', $id)->get();
                     
                 return $this->sendMessage($post, 'your Single Post get successfully', 200);

            }

            /**
             * Update the specified resource in storage.
             */
            public function update(Request $request, string $id)
            {
                $validateUser = Validator::make($request->all(), [
                    'title' => 'required',
                    'content' => 'required',
                    'description' => 'required',
                    'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
                ]);

                if ($validateUser->fails()) {
                    return $this->sendError('Validation error', $validateUser->errors(), 422);
                }

                $postImage = Post::select(['id' , 'image'])->where('id', $id)->first();

                if ($request->hasFile('image')) {
                    $destination = public_path().'/uploads/';
                    if ($postImage->image != '' && $postImage->image != null) {
                         $old_file = $destination . $postImage->image;
                         if (file_exists($old_file)) {
                             unlink($old_file);
                         }
                    }
                    $img = $request->file('image');
                    $imageName = time() . '.' . $img->getClientOriginalExtension();
                    $img->move(public_path().'/uploads/', $imageName);
                } else {
                    $imageName = $postImage->image;
                }
               
                $post = Post::where('id', $id)->update([
                    'title' => $request->title,
                    'content' => $request->content,
                    'description' => $request->description,
                    'image' => $imageName
                ]);

                return $this->sendMessage($post, 'Post updated successfully', 200);
            }

            /**
             * Remove the specified resource from storage.
             */
            
           public function destroy(string $id)
            {
                $post = Post::find($id);
                if (!$post) {
                    return $this->sendError('Post not found', [], 404);
                }
                $destination = public_path().'/uploads/';
                if ($post->image && file_exists($destination . $post->image)) {
                    unlink($destination . $post->image);
                }
                $post->delete();
                return $this->sendMessage($post, 'Post deleted successfully', 200);
            }



}


        



