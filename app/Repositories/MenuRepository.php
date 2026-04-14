<?php

namespace App\Repositories;

use App\Models\Page;
use App\Models\Category;
use App\Models\CategoryBlog;
use App\Models\CategoryPlace;

class MenuRepository
{
    public function getMenuData($language)
    {
        return [
            'infoPageAboutUs'       => $this->getPageBySlug('ve-chung-toi'),
            'categories'            => $this->getCategories(),
            'infoPageCompany'       => $this->getPageBySlug('danh-ba-doanh-nghiep'),
            'infoPageReport'        => $this->getPageBySlug('canh-bao-lua-dao'),
            'categoryBlogParent'    => $this->getCategoryBlogs(),
            'categoryPlaces'        => $this->getCategoryPlaces(),
            'infoPageTablePrice'    => $this->getPageBySlug('bang-gia-dang-tin'),
            'infoPageContact'       => $this->getPageBySlug('lien-he'),
            'language'              => $language,
        ];
    }

    protected function getPageBySlug($slug)
    {
        return Page::whereHas('seo', function ($query) use ($slug) {
                $query->where('slug', $slug);
            })
            ->with(['seo', 'seos'])
            ->first();
    }

    protected function getCategories()
    {
        return Category::select('category_info.*')
            ->with(['seo', 'seos', 'tags.infoTag'])
            ->join('seo', 'seo.id', '=', 'category_info.seo_id')
            ->orderBy('seo.ordering', 'DESC')
            ->get();
    }

    protected function getCategoryPlaces()
    {
        return CategoryPlace::select('category_place.*')
            ->with(['seo', 'seos'])
            ->join('seo', 'seo.id', '=', 'category_place.seo_id')
            ->orderBy('seo.ordering', 'DESC')
            ->get();
    }



    protected function getCategoryBlogs()
    {
        $blogs = CategoryBlog::getTreeCategory();
        return $blogs[0] ?? null;
    }
}