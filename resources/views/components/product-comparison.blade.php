@php
    $items = array_values(array_filter($products, 'is_array'));
    $rows = $rows();
    $diffMap = [];
    foreach ($rows as $row) {
        $diffMap[$row['key']] = $highlightDifferences && $differs($items, $row);
    }
    $ids = $ids();
    $options = ['count' => count($items), 'ids' => $ids];
@endphp
<div data-slot="product-comparison" data-count="{{ count($items) }}"
    x-data="{{ $alpine('uiProductComparison', $options) }}"
    {{ $attributes->twMerge(['flex w-full flex-col gap-3']) }}>
    @if (count($items) === 0)
        <p data-slot="product-comparison-empty" class="rounded-xl border border-dashed border-border p-6 text-center text-sm text-muted-foreground">{{ $emptyText() }}</p>
    @else
        <div class="overflow-x-auto rounded-xl border border-border" x-show="removed.length < count">
            <table class="w-full min-w-[42rem] border-collapse text-left text-sm" aria-label="{{ $label }}">
                <thead>
                    <tr>
                        <th scope="col" class="sticky left-0 z-10 w-36 min-w-32 border-b border-border bg-muted/60 px-4 py-3 align-bottom text-xs font-medium text-muted-foreground">
                            <span class="sr-only">{{ $productLabel }}</span>
                        </th>
                        @foreach ($items as $index => $product)
                            @php
                                $pid = (string) ($product['id'] ?? $index);
                                $title = (string) ($product['title'] ?? 'Product');
                            @endphp
                            <th scope="col" data-slot="comparison-product" data-index="{{ $index }}" data-product-id="{{ $pid }}"
                                class="min-w-[14rem] border-b border-l border-border bg-muted/40 p-4 align-top font-medium"
                                x-show="!removed.includes({{ $index }})">
                                <div class="relative flex flex-col gap-3">
                                    @if ($removable)
                                        <button type="button" data-slot="comparison-remove" x-on:click="remove({{ $index }})"
                                            aria-label="{{ $removeLabel }}: {{ $title }}"
                                            class="absolute top-0 right-0 z-10 inline-flex size-7 items-center justify-center rounded-lg text-muted-foreground transition-colors hover:bg-muted hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                                            <x-ui::icon name="x" class="size-4" />
                                        </button>
                                    @endif
                                    @if (! empty($product['image']))
                                        <img src="{{ $product['image'] }}" alt="{{ $title }}" loading="lazy"
                                            class="aspect-square w-full rounded-lg border border-border bg-muted/30 object-cover {{ $removable ? 'pr-8' : '' }}" />
                                    @endif
                                    @if (! empty($product['url']))
                                        <a href="{{ $product['url'] }}" class="pr-6 text-sm font-semibold text-foreground hover:underline">{{ $title }}</a>
                                    @else
                                        <span class="pr-6 text-sm font-semibold text-foreground">{{ $title }}</span>
                                    @endif
                                    @if (! empty($product['description']))
                                        <p class="line-clamp-2 text-xs leading-relaxed font-normal text-muted-foreground">{{ $product['description'] }}</p>
                                    @endif
                                </div>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        @php $rowDiffers = $diffMap[$row['key']] ?? false; @endphp
                        <tr class="border-b border-border last:border-b-0" data-row="{{ $row['key'] }}">
                            <th scope="row" class="sticky left-0 z-10 bg-background px-4 py-3 text-xs font-medium text-muted-foreground">
                                {{ $row['label'] }}
                            </th>
                            @foreach ($items as $index => $product)
                                <td data-slot="comparison-cell" data-row="{{ $row['key'] }}" @if ($rowDiffers) data-differs="true" @endif
                                    class="{{ $cx('border-l border-border px-4 py-3 align-middle', $rowDiffers ? 'bg-amber-500/5' : '') }}"
                                    x-show="!removed.includes({{ $index }})">
                                    @if ($row['type'] === 'price')
                                        @if (($product['price'] ?? null) !== null)
                                            <x-ui::price-display :price="$product['price']" :original="$product['original'] ?? null"
                                                :currency="$product['currency'] ?? 'USD'" :locale="$product['locale'] ?? null" size="sm" />
                                        @else
                                            <span class="text-muted-foreground">—</span>
                                        @endif
                                    @elseif ($row['type'] === 'rating')
                                        @if (($product['rating'] ?? null) !== null)
                                            <x-ui::star-rating :value="(float) $product['rating']" :count="$product['reviewCount'] ?? null" size="sm" :show-value="true" />
                                        @else
                                            <span class="text-muted-foreground">—</span>
                                        @endif
                                    @elseif ($row['type'] === 'stock')
                                        @if (! empty($product['stock']))
                                            <x-ui::stock-indicator :status="$product['stock']" :quantity="$product['stockQuantity'] ?? null" :show-quantity="true" size="sm" />
                                        @else
                                            <span class="text-muted-foreground">—</span>
                                        @endif
                                    @else
                                        @php $value = $cellValue($product, $row['key']); @endphp
                                        <span class="{{ $rowDiffers ? 'font-medium text-foreground' : 'text-muted-foreground' }}">{{ $value !== '' ? $value : '—' }}</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p data-slot="product-comparison-empty" class="rounded-xl border border-dashed border-border p-6 text-center text-sm text-muted-foreground"
            x-show="removed.length >= count" style="display:none">{{ $emptyText() }}</p>
    @endif
</div>
