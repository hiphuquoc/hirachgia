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
                <strong class="fs-6">{{ $item->seo->title ?? 'Chưa có tiêu đề' }}</strong>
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
            @if($item->user)
                <div class="small mt-1">
                    <i class="fa-regular fa-user text-muted"></i>
                    <span class="text-muted">{{ $item->user->name }}</span>
                </div>
            @endif
        </td>
        <td>
            <div class="mb-2">
                @if($item->post_status)
                    @php
                        $statusStyles = [
                            'published' => 'background-color: #28c76f; color: #fff;',
                            'pending' => 'background-color: #ffc107; color: #000;',
                            'draft' => 'background-color: #6c757d; color: #fff;',
                            'expired' => 'background-color: #dc3545; color: #fff;',
                            'rejected' => 'background-color: #dc3545; color: #fff;'
                        ];
                        $statusLabels = [
                            'published' => 'Đã đăng',
                            'pending' => 'Chờ duyệt',
                            'draft' => 'Bản nháp',
                            'expired' => 'Hết hạn',
                            'rejected' => 'Từ chối'
                        ];
                        $style = $statusStyles[$item->post_status] ?? 'background-color: #6c757d; color: #fff;';
                        $label = $statusLabels[$item->post_status] ?? $item->post_status;
                    @endphp
                    <span class="badge" style="{{ $style }} padding: 4px 8px; border-radius: 4px; font-size: 0.875rem; display: inline-block;">{{ $label }}</span>
                @endif
                @if($item->postPackage)
                    <div class="small mt-1">
                        <span class="badge" style="background-color: #0dcaf0; color: #000; padding: 4px 8px; border-radius: 4px; font-size: 0.875rem; display: inline-block;">{{ $item->postPackage->name }}</span>
                    </div>
                @endif
            </div>
            @if($item->seo)
                <div class="small text-muted">
                    <div><i class="fa-regular fa-calendar-plus"></i> {{ $item->created_at->format('d/m/Y H:i') }}</div>
                    @if($item->published_at)
                        <div><i class="fa-regular fa-calendar-check"></i> Đăng: {{ $item->published_at->format('d/m/Y') }}</div>
                    @endif
                    @if($item->expired_at)
                        <div><i class="fa-regular fa-clock"></i> Hết hạn: {{ $item->expired_at->format('d/m/Y') }}</div>
                    @endif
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
                <a href="{{ route('admin.post.view', ['id' => $item->id, 'language' => 'vi']) }}" 
                   class="btn btn-sm btn-warning" 
                   title="Chỉnh sửa">
                    <i class="fa-regular fa-edit"></i>
                </a>
                <a href="{{ route('admin.post.view', ['id' => $item->id, 'language' => 'vi', 'type' => 'copy']) }}" 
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
                'routeName' => 'admin.post.view',
            ])
        </td>
    </tr>
@endif

