<?php

namespace App\Http\Controllers;

use App\Services\ApiResponseService;
use App\Services\SearchService;
use Exception;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    
    protected $searchService, $apiResponseService;

    public function __construct(SearchService $searchService, ApiResponseService $apiResponseService)
    {
        $this->searchService = $searchService;
        $this->apiResponseService = $apiResponseService;
    }



    public function searchUser(Request $request)
    {
        try{
           
            $qry=$this->getQry($request);
            
            $search=$this->searchService->searchUsers($qry);
            if(!$search)
            {
                return $this->apiResponseService->success(true,'there is nothing to search about ',200);
            }
            return $this->apiResponseService->success($search,'the result : ',200);
        }
        catch(Exception $e)
        {
            return $this->apiResponseService->error('somthing went wrong',500);
        }
    }

    public function searchPost(Request $request)
    {
        try{
            $qry=$this->getQry($request);
         
            $search=$this->searchService->searchPosts($qry);
            if(!$search)
            {
                return $this->apiResponseService->success(true,'there is nothing to search about ',200);
            }
            return $this->apiResponseService->success($search,'the result : ',200);
        }
        catch(Exception $e)
        {
            return $this->apiResponseService->error('somthing went wrong',500);
        }
    }

    public function searchVideo(Request $request)
    {
        try{
            $qry=$this->getQry($request);
            $search=$this->searchService->searchVideos($qry);
            if(!$search)
            {
                return $this->apiResponseService->success(true,'there is nothing to search about',200);
            }
            return $this->apiResponseService->success($search,'the result : ',200);
        }
        catch(Exception $e)
        {
            return $this->apiResponseService->error('somthing went wrong',500);
        }
    }

    public function searchPodcast(Request $request)
    {
        try{
            $qry=$this->getQry($request);
            $search=$this->searchService->searchPodcasts($qry);
            if(!$search)
            {
                return $this->apiResponseService->success(true,'there is nothing to search about',200);
            }
            return $this->apiResponseService->success($search,'the result : ',200);
        }
        catch(Exception $e)
        {
            return $this->apiResponseService->error('somthing went wrong',500);
        }
    }

    public function searchLivestream(Request $request)
    {
        try{
            $qry=$this->getQry($request);
            $search=$this->searchService->searchLivestreams($qry);
            if(!$search)
            {
                return $this->apiResponseService->success(true,'there is nothing to search about ',200);
            }
            return $this->apiResponseService->success($search,'the result : ',200);
        }
        catch(Exception $e)
        {
            return $this->apiResponseService->error('somthing went wrong',500);
        }
    }
    public function getQry(Request $request)
    {
           $validated = $request->validate([
        'query' => 'required|string|min:2|max:255',
    ]);

    return $validated['query'];

    }

    public function showSearchList()
    {
        try{
            $list=$this->searchService->showSearchLists();
            if(!$list)
            {
                return $this->apiResponseService->success(true,'you don\'t have any search yet',200);
            }
            return $this->apiResponseService->success($list,'the search list : ',200);
        }
        catch(Exception $e)
        {
            return $this->apiResponseService->error('somthing went wrong',500);
        }
    }

    public function searchDelete(string $search_id)
    {
        try{
            $search=$this->searchService->searchDeletes($search_id);
            if(!$search)
            {
                return $this->apiResponseService->error('there is no search to delete',400);
            }
            return $this->apiResponseService->success($search,'the search has been deleted',200);
        }
        catch(Exception $e)
        {
            return $this->apiResponseService->error('somthing went wrong',500);
        }
    }
}
