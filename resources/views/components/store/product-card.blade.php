@props(['product'])
<article data-reveal="product" class="overflow-hidden rounded-xl border border-bina-line bg-white transition hover:-translate-y-0.5 hover:shadow-lg">
    <a href="{{ route('store.product', $product['slug']) }}" class="bj-product-card-image block bg-bina-canvas p-3">
        <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="h-36 w-full rounded-lg object-contain">
    </a>
    <div class="space-y-2 p-4">
        <p class="text-[10px] font-semibold tracking-wide text-bina-muted">{{ strtoupper($product['category']) }}</p>
        <a href="{{ route('store.product', $product['slug']) }}" class="block font-semibold">{{ $product['name'] }}</a>
        <p class="text-xl font-bold">Rp{{ number_format($product['price'], 0, ',', '.') }} <span class="text-xs font-normal text-bina-muted">/ {{ $product['unit'] }}</span></p>
        <span class="inline-flex rounded-md px-2.5 py-1 text-xs font-semibold {{ $product['stock'] > 0 ? 'bg-bina-success-soft text-bina-success' : 'bg-bina-danger-soft text-bina-danger' }}">{{ $product['stock'] > 0 ? 'Tersedia · '.$product['stock'].' '.$product['unit'] : 'Stok habis' }}</span>
    </div>
</article>
