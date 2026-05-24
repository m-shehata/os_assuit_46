<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::post('login', [\App\Http\Controllers\AuthController::class, 'login']);
//index     get     /posts
//show      get     /posts/id
//create    post    /posts
//update    put     /posts/id
//delete    delete  /posts/id

Route::group(['prefix' => 'v1'], function () {
    /**
     * @api {get} /posts Get Post list
     * @apiName GetPosts
     * @apiGroup Posts
     * @apiVersion 1.0.0
     *
     * @apiSuccessExample {json} Success-Response:
     *     HTTP/1.1 200 OK
      {
      "success": true,
      "message": "",
      "data": [
      {
      "id": 1,
      "title": "Et cupiditate delectus sed qui.",
      "description": "Magni voluptas dignissimos similique magnam aspernatur. Consequatur corrupti aperiam ad provident et. Eius dignissimos dolorem non quibusdam et velit voluptatem.",
      "user_id": null,
      "created_at": "2026-05-24T07:31:19.000000Z",
      "updated_at": "2026-05-24T07:31:19.000000Z"
      }
     * ]
     * }
     *  * @apiSampleRequest /api/v1/posts

     */
    Route::get('posts', [PostController::class, 'index']);

    /**
     * @api {get} /posts/:id Get Post details
     * @apiName GetPost
     * @apiGroup Posts
     * @apiVersion 1.0.0
     * @apiParam {Number} id Posts unique ID.
     *
     * @apiSuccess {String} title The post title.
     * @apiSuccess {String} description  The post description.
     * @apiSuccessExample {json} Success-Response:
     *     HTTP/1.1 200 OK
     *     {
     *       "title": "John",
     *       "description": "Doe"
     *     }
     * @apiErrorExample {json} Error-Response:
     *     HTTP/1.1 404 Not Found
     * {
     *  "success": false,
     *  "message": "Post with id 100 not found",
     *  "errors": []
     * }
     */
    Route::get('posts/{id}', [PostController::class, 'show']);
    Route::post('posts', [PostController::class, 'store'])->middleware('auth');
    Route::put('posts/{id}', [PostController::class, 'update'])->middleware('auth');
    Route::delete('posts/{id}', [PostController::class, 'destroy'])->middleware('auth');
});

Route::group(['prefix' => 'v2'], function () {
    
});
