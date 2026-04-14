@if(!empty($item))
    <tr id="oneItem-{{ $item->id }}">
        <td class="text-center">{{ $no }}</td>
        <td class="text-center">
            @php
                $urlImage = config('image.default');
                if(!empty($item->seo->image)) {
                    $urlImage = \App\Helpers\Image::getUrlImageSmallByUrlImage($item->seo->image);
                }
            @endphp
            <img src="{!! $urlImage.'?v='.time() !!}" 
                 style="width:150px;height:100px;object-fit:cover;border-radius:4px;" 
                 alt="{{ $item->seo->title ?? 'Image' }}" />
        </td>
        <td>
            <div class="mb-2">
                <strong class="fs-6">{{ $item->name ?? $item->seo->title ?? 'Chưa có tiêu đề' }}</strong>
            </div>
            @if($item->seo && $item->seo->description)
                <div class="text-muted small mb-1">
                    {{ \App\Helpers\Charactor::limit($item->seo->description, 100) }}
                </div>
            @endif
            @if($item->seo && $item->seo->slug_full)
                <div class="small">
                    <i class="fa-regular fa-link text-muted"></i>
                    <span class="text-muted">{{ $item->seo->slug_full }}</span>
                </div>
            @endif
        </td>
        <td>
            <div class="mb-2">
                @if($item->seo)
                    <div class="small">
                        <strong>Đánh giá:</strong>
                        <span class="badge" style="background-color: #ffc107; color: #000; padding: 4px 8px; border-radius: 4px; font-size: 0.875rem;">{{ $item->seo->rating_aggregate_star ?? 0 }}</span> sao
                        <span class="badge" style="background-color: #0dcaf0; color: #000; padding: 4px 8px; border-radius: 4px; font-size: 0.875rem; margin-left: 4px;">{{ $item->seo->rating_aggregate_count ?? 0 }}</span> lượt
                    </div>
                @endif
            </div>
            @if($item->seo)
                <div class="small text-muted">
                    <div><i class="fa-regular fa-calendar-plus"></i> {{ $item->seo->created_at->format('d/m/Y H:i') }}</div>
                    <div><i class="fa-regular fa-calendar-check"></i> {{ $item->seo->updated_at->format('d/m/Y H:i') }}</div>
                </div>
            @endif
        </td>
        <td class="text-center">
            <div class="btn-group" role="group">
                <a href="/{{ $item->seo->slug_full ?? '#' }}" 
                   target="_blank" 
                   class="btn btn-sm btn-info" 
                   title="Xem trang">
                    <i class="fa-regular fa-eye"></i>
                </a>
                <a href="{{ route('admin.exchange.view', ['id' => $item->id, 'language' => 'vi']) }}" 
                   class="btn btn-sm btn-warning" 
                   title="Chỉnh sửa">
                    <i class="fa-regular fa-edit"></i>
                </a>
                <a href="{{ route('admin.exchange.view', ['id' => $item->id, 'language' => 'vi', 'type' => 'copy']) }}" 
                   class="btn btn-sm btn-secondary" 
                   title="Sao chép">
                    <i class="fa-regular fa-copy"></i>
                </a>
                <button type="button" 
                        class="btn btn-sm btn-danger" 
                        title="Xóa"
                        onclick="deleteItem({{ $item->id }})">
                    <i class="fa-regular fa-trash"></i>
                </button>
            </div>
        </td>
    </tr>
    <tr id="oneItemSub-{{ $item->id }}">
        <td colspan="5"> 
            @include('admin.template.languageBox', [
                'item' => $item,
                'routeName' => 'admin.exchange.view',
            ])
        </td>
    </tr>
    <!-- nếu có phần tử con => viết tiếp -->
    @if(!empty($item->childs)&&$item->childs->isNotEmpty())
        @foreach($item->childs as $child)
            @include('admin.exchange.row', [
                'item'  => $child,
                'no'    => $no.'.'.($loop->index+1),
            ])
        @endforeach
    @endif
@endif
