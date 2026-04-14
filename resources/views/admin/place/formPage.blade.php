<div class="formBox">
    <div class="formBox_full">
        <!-- One Row -->
        @php
            $chatgptDataAndEvent = [];
            foreach($prompts as $prompt){
                if($language=='vi'){
                    if($prompt->reference_name=='title'&&$prompt->type=='auto_content'){
                        $chatgptDataAndEvent = \App\Helpers\Charactor::generateChatgptDataAndEvent($item, $prompt, $language, 'title');
                        break;
                    }
                }else {
                    if($prompt->reference_name=='title'&&$prompt->type=='translate_content'){
                        $chatgptDataAndEvent = \App\Helpers\Charactor::generateChatgptDataAndEvent($item, $prompt, $language, 'title');
                        break;
                    }
                }
            }
        @endphp
        <div class="formBox_column2_item_row">
            <div class="inputWithNumberChacractor">
                <span data-toggle="tooltip" data-placement="top" title="
                    Đây là Tiêu đề được hiển thị trên website
                ">
                    <i class="explainInput" data-feather='alert-circle'></i>
                    <label class="form-label inputRequired" for="title">Tiêu đề (Tên địa điểm)</label>
                    @if(!empty($chatgptDataAndEvent['eventChatgpt']))
                        <i class="fa-solid fa-arrow-rotate-left reloadContentIcon" onclick="{{ $chatgptDataAndEvent['eventChatgpt'] ?? null }}"></i>
                    @endif
                </span>
                <div class="inputWithNumberChacractor_count" data-charactor="title">
                    {{ !empty($itemSeo->title) ? mb_strlen($itemSeo->title) : 0 }}
                </div>
            </div>
            <input type="text" class="form-control {{ !empty($flagCopySource)&&$flagCopySource==true ? 'inputSuccess' : '' }}" id="title" name="title" value="{{ old('title') ?? $itemSeo->title ?? null }}" {{ $chatgptDataAndEvent['dataChatgpt'] ?? null }} required>
            <div class="invalid-feedback">{{ config('admin.massage_validate.not_empty') }}</div>
        </div>
        
        <!-- Các thông tin thêm của địa điểm -->
        <div class="formBox_column2_item_row">
            <span data-toggle="tooltip" data-placement="top" title="Địa chỉ của địa điểm">
                <i class="explainInput" data-feather='alert-circle'></i>
                <label class="form-label" for="address">Địa chỉ</label>
            </span>
            <input type="text" class="form-control" id="address" name="address" value="{{ old('address') ?? $item->address ?? null }}">
        </div>

        <div class="formBox_column2_item_row">
            <span data-toggle="tooltip" data-placement="top" title="Số điện thoại liên lạc">
                <i class="explainInput" data-feather='alert-circle'></i>
                <label class="form-label" for="phone">Số điện thoại</label>
            </span>
            <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone') ?? $item->phone ?? null }}">
        </div>

        <div class="formBox_column2_item_row">
            <span data-toggle="tooltip" data-placement="top" title="Website hoặc Fanpage">
                <i class="explainInput" data-feather='alert-circle'></i>
                <label class="form-label" for="website">Website / Fanpage</label>
            </span>
            <input type="text" class="form-control" id="website" name="website" value="{{ old('website') ?? $item->website ?? null }}">
        </div>

        <div class="formBox_column2_item_row">
            <span data-toggle="tooltip" data-placement="top" title="Thời gian mở cửa">
                <i class="explainInput" data-feather='alert-circle'></i>
                <label class="form-label" for="working_time">Giờ hoạt động</label>
            </span>
            <input type="text" class="form-control" id="working_time" name="working_time" value="{{ old('working_time') ?? $item->working_time ?? null }}" placeholder="VD: 08:00 - 22:00">
        </div>

        <div class="formBox_column2_item_row">
            <span data-toggle="tooltip" data-placement="top" title="Mức giá tham khảo">
                <i class="explainInput" data-feather='alert-circle'></i>
                <label class="form-label" for="price">Mức giá</label>
            </span>
            <input type="text" class="form-control" id="price" name="price" value="{{ old('price') ?? $item->price ?? null }}" placeholder="VD: 50.000đ - 200.000đ">
        </div>

        <div class="formBox_column2_item_row">
            <span data-toggle="tooltip" data-placement="top" title="Mã nhúng iFrame Google Map">
                <i class="explainInput" data-feather='alert-circle'></i>
                <label class="form-label" for="map">Google Map (iFrame)</label>
            </span>
            <textarea class="form-control" id="map" name="map" rows="3">{{ old('map') ?? $item->map ?? null }}</textarea>
        </div>
        
        @if($language=='vi')
            <!-- One Row -->
            <div class="formBox_column2_item_row mt-2">
                <span data-toggle="tooltip" data-placement="top" title="
                    Danh sách các Category mà Địa Điểm này thuộc
                ">
                    <i class="explainInput" data-feather='alert-circle'></i>
                    <label class="form-label" for="categories">Chuyên mục Danh mục Địa điểm</label>
                </span>
                <div class="{{ !empty($flagCopySource)&&$flagCopySource==true ? 'boxInputSuccess' : '' }}">
                    <select class="select2 form-select select2-hidden-accessible" id="categories" name="categories[]" aria-hidden="true" multiple="true">
                        @if(!empty($parents))
                            @foreach($parents as $c)
                                @php
                                    $selected = null;
                                    $oldCategories = old('categories', []);
                                    if(in_array($c->id, $oldCategories)) {
                                        $selected = 'selected';
                                    } else if (!empty($item->categories) && $item->categories->isNotEmpty()) {
                                        foreach($item->categories as $cCategory) {
                                            if($c->id == $cCategory->infoCategory->id) {
                                                $selected = 'selected';
                                                break;
                                            }
                                        }
                                    }
                                @endphp
                                @if(!empty($c->seo)&&$c->seo->level>1)
                                    <option value="{{ $c->id }}" {{ $selected }}>{{ $c->seo->title }}</option>
                                @else
                                    <option value="{{ $c->id }}" {{ $selected }} style="font-weight:bold;">{{ $c->seo->title }}</option>
                                @endif
                            @endforeach
                        @endif
                    </select>                    
                </div>
            </div>
            
            <!-- One Row -->
            <div class="formBox_full_item">
                <div class="form-check form-check-success">
                    @php
                        if(empty($item)){
                            $flagCheck = !empty($itemSource->status)&&($itemSource->status==1) ? 'checked' : null;
                        }else {
                            $flagCheck = !empty($item->status)&&($item->status==1) ? 'checked' : null;
                        }
                    @endphp
                    <input id="status" type="checkbox" class="form-check-input" name="status" {{ $flagCheck }}>
                    <label class="form-check-label" for="status">Cho phép hiển thị</label>
                </div>
            </div>
            <!-- One Row -->
            <div class="formBox_full_item">
                <div class="form-check form-check-success">
                    @php
                        if(empty($item)){
                            $flagCheck = !empty($itemSource->outstanding)&&($itemSource->outstanding==1) ? 'checked' : null;
                        }else {
                            $flagCheck = !empty($item->outstanding)&&($item->outstanding==1) ? 'checked' : null;
                        }
                    @endphp
                    <input id="outstanding" type="checkbox" class="form-check-input" name="outstanding" {{ $flagCheck }}>
                    <label class="form-check-label" for="outstanding">Địa điểm nổi bật</label>
                </div>
            </div>
        @endif
        
    </div>
</div>
