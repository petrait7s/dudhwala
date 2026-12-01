<div>
  <p><a href="{{ route('admin.products') }}">← {{ __('admin.nav.products') }}</a></p>
  <h2>{{ $product ? $product->name_bn : __('admin.new') }}</h2>
  @if(! $canManage)<div class="note">{{ __('admin.view_only') }}</div>@endif
  @if($flash)<div class="note ok">{{ $flash }}</div>@endif @if($error)<div class="note bad">{{ $error }}</div>@endif

  <form class="card" wire:submit="saveProduct">
    <fieldset @disabled(! $canManage) style="border:0;padding:0;margin:0">
    <div class="grid2">
      <label>{{ __('admin.category') }}<select wire:model="form.category_id">@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name_bn }}</option>@endforeach</select></label>
      <label>{{ __('admin.slug') }}<input wire:model="form.slug">@if(in_array('slug', $badFields))<span class="err">!</span>@endif</label>
      <label>{{ __('admin.name_bn') }}<input wire:model="form.name_bn"></label>
      <label>{{ __('admin.name_en') }}<input wire:model="form.name_en"></label>
      <label>{{ __('admin.outer_city') }}<select wire:model="form.outer_city_status"><option value="">{{ __('admin.outer_default') }}</option>@foreach($outerOptions as $o)<option value="{{ $o }}">{{ __('admin.outer.'.$o) }}</option>@endforeach</select></label>
      <label style="align-self:end"><input type="checkbox" wire:model="form.name_verified" style="width:auto"> {{ __('admin.name_verified') }}</label>
    </div>
    <div class="grid2" style="margin-top:.7rem">
      @foreach(['description_bn' => 'description', 'ingredients_bn' => 'ingredients', 'allergens_bn' => 'allergens', 'storage_bn' => 'storage', 'shelf_life_bn' => 'shelf_life'] as $f => $l)
        <label>{{ __('admin.'.$l) }}<textarea rows="2" wire:model="form.{{ $f }}"></textarea></label>
      @endforeach
    </div>
    @if($canManage)<p><button class="btn" type="submit">{{ __('admin.save') }}</button></p>@endif
    </fieldset>
  </form>

  @if($product)
  <style>
  .pz{display:grid;grid-template-columns:minmax(0,220px) 1fr;gap:1.2rem;align-items:start}
  .drop{position:relative;display:grid;place-items:center;text-align:center;gap:.3rem;border:2px dashed var(--brand2);border-radius:14px;background:var(--cell);color:var(--teal);padding:1.2rem;min-height:150px;font-weight:700;cursor:pointer;transition:background .15s,border-color .15s}
  .drop:hover,.drop:focus-within{background:#fff;border-color:var(--teal)}
  .drop input{position:absolute;inset:0;opacity:0;cursor:pointer;margin:0;width:100%;height:100%}
  .drop small{font-weight:500;color:var(--muted)}
  .drop svg{width:30px;height:30px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
  .mainph{width:100%;aspect-ratio:1;object-fit:cover;border-radius:14px;border:1px solid var(--line);display:block;background:#fff}
  .noph{width:100%;aspect-ratio:1;border-radius:14px;border:1px dashed var(--line);display:grid;place-items:center;color:var(--muted);background:var(--cell);font-weight:600}
  .gal{display:grid;grid-template-columns:repeat(auto-fill,minmax(110px,1fr));gap:.7rem;margin-top:.4rem}
  .gal figure{margin:0;position:relative}
  .gal img{width:100%;aspect-ratio:1;object-fit:cover;border-radius:10px;display:block;border:1px solid var(--line)}
  .gal .rm{position:absolute;top:6px;right:6px;background:rgba(15,20,66,.82);color:#fff;border:0;border-radius:99px;font:inherit;font-size:.74rem;font-weight:700;padding:.15rem .6rem;cursor:pointer}
  .gal .drop{min-height:0;aspect-ratio:1;padding:.6rem;font-size:.82rem}
  .upl{color:var(--teal);font-weight:700;font-size:.85rem}
  @media (max-width:640px){.pz{grid-template-columns:1fr}}
  </style>
  <div class="card">
    <h3>{{ __('admin.photo') }}</h3>
    <div class="pz">
      <div>
        @if($product->image_path)<img class="mainph" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->image_path) }}?v={{ $product->image_version }}" alt="{{ $product->name_bn }}">
        @else<div class="noph">{{ __('admin.f_noimg') }}</div>@endif
      </div>
      <div>
        @if($canManage)
        <label class="drop">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4M7 9l5-5 5 5M4 16v4h16v-4"/></svg>
          <span>{{ $product->image_path ? __('admin.photo_change') : __('admin.photo_add') }}</span>
          <small>{{ __('admin.photo_drop') }}<br>{{ __('admin.photo_types') }}</small>
          <input type="file" wire:model="photo" accept="image/jpeg,image/png,image/webp" aria-label="{{ __('admin.upload') }}">
        </label>
        <p class="upl" wire:loading wire:target="photo">{{ __('admin.uploading') }}</p>
        @endif

        <h4>{{ __('admin.gallery') }} <small class="muted">({{ $gallery->count() }}/5)</small></h4>
        <div class="gal">
          @foreach($gallery as $g)
            <figure><img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($g->path) }}" alt="">
              @if($canManage)<button type="button" class="rm" wire:click="removeExtra({{ $g->id }})" wire:confirm="{{ __('admin.remove') }}?">{{ __('admin.remove') }}</button>@endif</figure>
          @endforeach
          @if($canManage && $gallery->count() < 5)
            <label class="drop"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg><span>{{ __('admin.gallery_add') }}</span>
              <input type="file" wire:model="extra" accept="image/jpeg,image/png,image/webp" aria-label="{{ __('admin.gallery_add') }}"></label>
          @endif
        </div>
        <p class="upl" wire:loading wire:target="extra">{{ __('admin.uploading') }}</p>
      </div>
    </div>
  </div>

  <div class="card">
    <h3>{{ __('admin.variants') }}</h3>
    @foreach($variants as $id => $v)
      <div style="border-bottom:1px solid var(--line);padding:.7rem 0">
        <div class="grid2">
          <label>{{ __('admin.label_bn') }}<input wire:model="variants.{{ $id }}.label_bn" @disabled(! $canManage)></label>
          <label>{{ __('admin.label_en') }}<input wire:model="variants.{{ $id }}.label_en" @disabled(! $canManage)></label>
          <label>{{ __('admin.price') }}<input wire:model="variants.{{ $id }}.price" inputmode="decimal" @disabled(! $canManage)></label>
          <label>{{ __('admin.compare_at') }}<input wire:model="variants.{{ $id }}.compare_at" inputmode="decimal" @disabled(! $canManage)></label>
          <label>{{ __('admin.max_qty') }}<input type="number" wire:model="variants.{{ $id }}.max_qty" @disabled(! $canManage)></label>
          <label style="align-self:end"><input type="checkbox" wire:model="variants.{{ $id }}.track_stock" style="width:auto" @disabled(! $canManage)> {{ __('admin.track_stock') }}</label>
        </div>
        @if($v['price'] === '')<span class="pill warn">{{ __('admin.unpriced') }}</span>@endif
        @if($canManage)<div class="row" style="margin-top:.4rem"><button class="btn" wire:click="saveVariant({{ $id }})">{{ __('admin.save') }}</button><button class="btn alt" wire:click="deleteVariant({{ $id }})" wire:confirm="{{ __('admin.delete') }}?">{{ __('admin.delete') }}</button></div>@endif

        @if($v['track_stock'])
        <div style="margin-top:.5rem"><strong>{{ __('admin.stock') }}</strong>
          @foreach($outlets as $o)
            <div class="row" style="margin:.25rem 0"><span style="min-width:160px">{{ $o->name_bn }}</span>
              <input style="width:100px" wire:model="stock.{{ $id }}-{{ $o->id }}" inputmode="numeric" @disabled(! $canManage)>
              @if($canManage)<button class="btn alt" wire:click="saveStock({{ $id }}, {{ $o->id }})">{{ __('admin.set_stock') }}</button>@endif</div>
          @endforeach
        </div>
        @endif
      </div>
    @endforeach
    @if($canManage && count($variants))<p style="margin-top:.7rem"><label>{{ __('admin.stock_reason') }}<input wire:model="stockReason"></label></p>@endif

    @if($canManage)
    <h4>{{ __('admin.add') }}</h4>
    <div class="grid2">
      <label>{{ __('admin.label_bn') }}<input wire:model="newVariant.label_bn"></label>
      <label>{{ __('admin.label_en') }}<input wire:model="newVariant.label_en"></label>
      <label>{{ __('admin.price') }}<input wire:model="newVariant.price" inputmode="decimal"></label>
      <label>{{ __('admin.max_qty') }}<input type="number" wire:model="newVariant.max_qty"></label>
    </div>
    <p><button class="btn" wire:click="addVariant">{{ __('admin.add') }}</button></p>
    @endif
  </div>
  @endif
</div>
