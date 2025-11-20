<div class="card h-100">
    @if($o->thumbnail)
        <img src="{{ asset($o->thumbnail) }}" class="card-img-top"
             style="height:150px;object-fit:cover;">
    @endif

    <div class="card-body">
        <h6 class="card-title">
            <a href="{{ route('offer.view', [$o->category->slug, $o->slug]) }}">
                {{ \Illuminate\Support\Str::limit($o->title, 80) }}
            </a>
        </h6>

        <p class="small text-muted">
            {{ $o->category->name }}
        </p>

        <div class="d-flex justify-content-between">
            <span class="text-muted small">Views: {{ $o->views }}</span>

            <span class="badge bg-{{ 
                $o->final_statement == 1 ? 'success' :
                ($o->final_statement == 2 ? 'danger' : 'warning') 
            }}">
                {{
                    $o->final_statement == 1 ? 'True' :
                    ($o->final_statement == 2 ? 'False' : 'Verifying')
                }}
            </span>
        </div>
    </div>
</div>
