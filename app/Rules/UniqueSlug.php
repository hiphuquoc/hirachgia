<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\Seo;
use App\Http\Controllers\Admin\HelperController;

class UniqueSlug implements Rule {
    protected $request;
    protected $titleMatch;
    protected $languageMatch;

    public function __construct($request) {
        $this->request = $request;
    }

    public function passes($attribute, $value) {
        $language = $this->request->get('language');
        $type = !empty($this->request->get('seo_id')) && $this->request->get('type') == 'edit' ? 'update' : 'insert';
        $idSeo = $this->request->get('seo_id');
        $parent = $this->request->get('parent') ?? 0;
        $tableType = $this->request->get('type') ?? '';
        
        // Với post_info, không cần validate unique vì đã có hậu tố ngẫu nhiên
        if ($tableType === 'post_info') {
            return true;
        }
        
        $slugFull = Seo::buildFullUrl($this->request->get('slug'), $parent);

        // Kiểm tra unique bằng cách query trực tiếp (thay vì dùng checkSlugFullUnique)
        $query = Seo::where('slug_full', $slugFull);
        if ($type === 'update' && !empty($idSeo)) {
            $query->where('id', '!=', $idSeo);
        }
        $idSeoMatch = $query->first();
        
        if ($idSeoMatch) {
            $infoPageMatch = HelperController::getFullInfoPageByIdSeo($idSeoMatch->id);
            $this->languageMatch  = '';
            $this->titleMatch     = '';
            if ($infoPageMatch && isset($infoPageMatch->seos)) {
            foreach ($infoPageMatch->seos as $seo) {
                if (!empty($seo->infoSeo->language) && $seo->infoSeo->language == $language) {
                    $this->languageMatch = $seo->infoSeo->language;
                        $this->titleMatch = $infoPageMatch->seo->title ?? '';
                    break;
                    }
                }
            }
            return false;
        }
        return true;
    }

    public function message() {
        return 'Dường dẫn tĩnh đã trùng với trang '.$this->titleMatch.' (ngôn ngữ '.$this->languageMatch.') trên hệ thống!';
    }
}
