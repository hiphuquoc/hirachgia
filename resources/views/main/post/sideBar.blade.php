<div class="stickyBox">
    <!-- box liên hệ -->
    @if(!empty($contact))
        @php
            $contactName = $contact->name ?? null;
            $imageAvatar = config('image.icon_default');
            if(!empty($contact->avatar_file_cloud)) {
                $imageAvatar = \App\Helpers\Image::getUrlImageCloud($contact->avatar_file_cloud);
            }
            
            // Mask phone number (hide last 3 digits) - sử dụng helper Charactor
            $fullPhone = $contact->phone ?? '';
            $maskedPhone = $fullPhone ? \App\Helpers\Charactor::maskPhone($fullPhone) : '---';
        @endphp
        <div class="founderBox" data-post-id="{{ $item->id ?? 0 }}">
            <div class="founderBox_infoBox">
                <div class="founderBox_infoBox_image">
                    <img src="{{ $imageAvatar }}" alt="{{ $contactName }}" title="{{ $contactName }}" loading="lazy" />
                </div>
                <div class="founderBox_infoBox_info">
                    <div class="founderBox_infoBox_info_title maxLine_1">{{ $contactName }}</div> 
                    <div class="founderBox_infoBox_info_subTile maxLine_1">{{ $contact->position ?? null }}</div>
                </div>
            </div>
            <div class="founderBox_contactBox">
                <div class="founderBox_contactBox_note">
                    Liên hệ để nhận thông tin chi tiết!
                </div>
                <div class="founderBox_contactBox_box">
                    @if(!empty($contact->zalo))
                    <a href="https://zalo.me/{{ $contact->zalo }}" target="_blank" class="founderBox_contactBox_box_item chatWithZalo" onclick="trackZaloClick({{ $item->id ?? 0 }})">
                        <img src="https://hoptackinhdoanh.storage.googleapis.com/storage/images/logo-transperant.webp" alt="chat Zalo với {{ $contactName }}" title="chat Zalo với {{ $contactName }}" loading="lazy" />
                        <div>Chat qua Zalo</div>
                    </a>
                    @endif
                    <a href="tel:{{ $fullPhone }}" class="phoneRevealBox" 
                            data-post-id="{{ $item->id ?? 0 }}" 
                            data-phone-full="{{ $fullPhone }}"
                            data-phone-masked="{{ $maskedPhone }}"
                            onclick="revealPhoneSidebar(this, event)">
                        <div class="phoneRevealBox_main">
                            <svg class="phoneRevealBox_icon"><use xlink:href="#icon_phone_volume"></use></svg>
                            <span class="phoneRevealBox_number">{{ $maskedPhone }}</span>
                        </div>
                        <span class="phoneRevealBox_hint">Nhấn để hiện số</span>
                        <span class="phoneRevealBox_action">Nhấn để gọi</span>
                    </a>
                </div>
                
                {{-- Share buttons --}}
                <div class="founderBox_shareBox">
                    <div class="founderBox_shareBox_title">Chia sẻ tin này</div>
                    <div class="founderBox_shareBox_buttons">
                        <button type="button" class="shareBtn shareBtn--facebook" onclick="sharePost('facebook', {{ $item->id ?? 0 }})" title="Chia sẻ Facebook">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </button>
                        <button type="button" class="shareBtn shareBtn--zalo" onclick="sharePost('zalo', {{ $item->id ?? 0 }})" title="Chia sẻ Zalo">
                            <svg viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="11"/><text x="12" y="16" text-anchor="middle" fill="white" font-size="10" font-weight="bold">Z</text></svg>
                        </button>
                        <button type="button" class="shareBtn shareBtn--twitter" onclick="sharePost('twitter', {{ $item->id ?? 0 }})" title="Chia sẻ Twitter">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </button>
                        <button type="button" class="shareBtn shareBtn--copy" onclick="copyPostLink({{ $item->id ?? 0 }})" title="Sao chép liên kết">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- mục lục -->
    @if(empty($contents)||$contents->count()>=2)
        <div class="sidebarBox hide-990">
            <div class="sidebarBox_title">
                Mục lục
            </div>
            <div class="sidebarBox_box">
                <div class="tocContentSidebar">
                    @foreach($contents as $content)
                        @php
                            $idBox = \App\Helpers\Charactor::convertStrToUrl($content->title);
                        @endphp
                        <a href="#{{ $idBox }}" class="tocContentSidebar_item">
                            <svg><use xlink:href="#{{ $content->icon ?? null }}"></use></svg>
                            <div>{{ $content->title ?? null }}</div>
                        </a>
                    @endforeach
                    <!-- tài liệu đính kèm -->
                    @if(!empty($itemSeo->attachments)&&$itemSeo->attachments->isNotEmpty())
                        <a href="#tai-lieu-dinh-kem" class="tocContentSidebar_item">
                            <svg><use xlink:href="#icon_paperclip"></use></svg>
                            <div>Tài liệu đính kèm</div>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>