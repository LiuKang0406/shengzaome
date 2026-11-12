<?php

namespace App\Http\Controllers\Home\Home;

use App\Http\Controllers\Home\Common\CommonController;
use App\Models\Article;
use App\Models\Column;
use Jenssegers\Agent\Agent;

class ArticleController extends CommonController
{
    public function details($category, $aid)
    {
        $article = new Article();
        $column = new Column();

        $typeinfo = $column->category($category);
        $top_category = $column->getTopCategory($typeinfo->id);

        // $previousArticle = Article::where('id', '<', $aid)->orderBy('id', 'desc')->first();
        // $nextArticle     = Article::where('id', '>', $aid)->orderBy('id', 'asc')->first();
        $data = [
            'category' => $typeinfo,
            'top_category' => $top_category,
            'bread_crumb' => $column->bread_crumb($category),
            'children_category' => $column->children_tree($top_category->id),
            'article' => $article->article($aid),
            'arclist' => $article
        ];

        $agent = new Agent();

        if ($agent->isMobile()) {
            return view('Home/' . $typeinfo->template_article, $data);
        } else {
            return view('Home/' . $typeinfo->template_article, $data);
        }
    }
}
