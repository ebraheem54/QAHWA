<?php

namespace App\Http\Controllers\Api\V1\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostPlayResource;
use App\Services\ApiResponseService;
use App\Services\PostPlayService;
use Exception;
use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Validation\Rule;

    class PostPlayController extends Controller
{
    
    protected $postPlayService,$apiResponseService;
   
    public function __construct(PostPlayService $postPlayService,ApiResponseService $apiResponceService)
     {
        $this->postPlayService  = $postPlayService;
        $this->apiResponseService = $apiResponceService;
     }
    
    public function postPlay(Post $post)
    {
        try{
            $viewed=$this->postPlayService->play($post);
            if(!$viewed)
            {
                return $this->apiResponseService->success('the operation was done before',200);
            }
            return $this->apiResponseService->success($viewed,'the operation has been done successfuly',200);
        }
        catch(Exception $e)
        {
            return $this->apiResponseService->error('somthing went wrong',500);
        }
    }


    public function getPlayedPosts(Request $request)
    {
            $validated = $request->validate([
                 'type' => [
                        'string',
                        Rule::in(['video', 'podcast']),
                    ],
                     ]);

             $type = $validated['type'];
            $posts =  $this->postPlayService->getPlayedPosts($type);    
    return PostPlayResource::collection($posts);

    }

   
}