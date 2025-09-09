<div class="partner-logo">
    <div class="container">
        <div class="logo-carousel owl-carousel">
            @if($partner_logos->isNotEmpty())
                @foreach($partner_logos as $partner_logo)
            <div class="logo-item">
                <div class="tablecell-inner">
                    <img src="{{ asset('uploads/settings/logo-carousel/'. $partner_logo->image) }}" alt="">
                </div>
            </div>
                @endforeach
            @else
                <p>No result found.</p>
            @endif 
        </div>
    </div>
</div>