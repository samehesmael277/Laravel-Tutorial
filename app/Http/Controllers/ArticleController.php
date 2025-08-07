<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function createArticle(Request $request)
    {
        $user = $request->user();
        $article = Article::create(
            [
                "title" => "article title 123",
                "body" => "article body 123" // OR null
            ]
        );

        return response()->json([
            "article" => $article,
            "user" => $user
        ]);
    }

    public function getArticles()
    {
        $articles = Article::all();
        return $articles;
    }

    public function getArticle($id)
    {
        $article = Article::find($id);
        return $article;
    }

    public function deleteArticle($id)
    {
        $article = Article::find($id);
        $article->delete();
        return "Article deleted success";
    }

    public function updateArticle(Request $request, $id)
    {
        $article = Article::find($id);
        $article->title = $request->input("title");
        $article->body = $request->input("body");
        $article->save();
        return $article;
    }
}
