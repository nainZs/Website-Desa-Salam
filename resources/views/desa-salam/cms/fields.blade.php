@php
$names=['title'=>'Judul','subtitle'=>'Subjudul','text'=>'Deskripsi singkat','body'=>'Isi artikel','description'=>'Deskripsi','story'=>'Cerita desa','vision'=>'Visi','mission'=>'Misi','image'=>'Gambar','icon'=>'Ikon','logo'=>'Logo website','name'=>'Nama','tagline'=>'Keterangan lokasi','district'=>'Kecamatan','regency'=>'Kabupaten','province'=>'Provinsi','code'=>'Kode desa','value'=>'Angka','unit'=>'Satuan','label'=>'Label','category'=>'Kategori','caption'=>'Keterangan foto','slug'=>'Alamat artikel (slug)','id'=>'Kode unik','owner'=>'Pemilik usaha','day'=>'Tanggal (angka)','month'=>'Bulan (singkatan)','location'=>'Lokasi','time'=>'Jam','date'=>'Tanggal publikasi','requirements'=>'Persyaratan','monday_days'=>'Hari pelayanan utama','monday_hours'=>'Jam pelayanan utama','friday_days'=>'Hari pelayanan singkat','friday_hours'=>'Jam pelayanan singkat'];
$isImage=preg_match('/(^|\.)(image|icon|logo)$|^images\./',$keypath);
@endphp
@if(is_array($template))
 @if(array_is_list($template))
 @php($fixedStats = $keypath === 'stats')
 @php($token='__NEW_'.substr(md5($path),0,8).'__')
 <div class="cms-list" data-list data-prefix="{{ $path }}" data-token="{{ $token }}"><div data-items>
 @foreach(is_array($value) ? $value : [] as $i=>$item)<fieldset class="cms-item" data-item><legend>{{ $fixedStats ? (\App\Support\SiteContent::definitions()['beranda']['defaults']['stats'][$i]['label'] ?? 'Statistik') : ($keypath==='news' ? 'Publikasi '.($i+1) : 'Item '.($i+1)) }}</legend>@include('desa-salam.cms.fields',['template'=>$template[0],'value'=>$item,'path'=>$path.'['.$i.']','keypath'=>$keypath.'.'.$i,'fieldLabel'=>'','depth'=>$depth+1])@unless($fixedStats)<button type="button" class="button button-outline" data-move="up">↑ Naik</button> <button type="button" class="button button-outline" data-move="down">↓ Turun</button> <button type="button" class="cms-remove" data-remove>Hapus item</button>@endunless</fieldset>@endforeach
 </div><template data-template><fieldset class="cms-item" data-item><legend>Item baru</legend>@include('desa-salam.cms.fields',['template'=>$template[0],'value'=>$template[0],'path'=>$path.'['.$token.']','keypath'=>$keypath.'.'.$token,'fieldLabel'=>'','depth'=>$depth+1])@unless($fixedStats)<button type="button" class="button button-outline" data-move="up">↑ Naik</button> <button type="button" class="button button-outline" data-move="down">↓ Turun</button> <button type="button" class="cms-remove" data-remove>Hapus item</button>@endunless</fieldset></template><input type="hidden" data-empty-list name="{{ $path }}" value="__EMPTY_LIST__" @disabled(is_array($value) && count($value)>0)>@unless($fixedStats)<button type="button" class="button button-outline" data-add>+ {{ $keypath==='news' ? 'Buat berita' : 'Tambah item' }}</button>@endunless</div>
 @else
 <div class="cms-fields">@foreach($template as $k=>$child)
 @include('desa-salam.cms.fields',['template'=>$child,'value'=>$value[$k]??$child,'path'=>$path.'['.$k.']','keypath'=>$keypath.'.'.$k,'fieldLabel'=>($keypath === 'stats' || str_starts_with($keypath,'stats.')) ? 'Jumlah / luas' : ($labels[$section.'.'.$keypath.'.'.$k]??($names[$k]??ucfirst($k))),'depth'=>$depth+1])
 @endforeach</div>
 @endif
@else
 @php($fieldId='f-'.md5($path))
 @if(in_array(last(explode('.',$keypath)), ['id','slug']))
 <input type="hidden" name="{{ $path }}" value="{{ $value }}" data-auto-id>
 @else
 <div class="cms-field"><label for="{{ $fieldId }}">{{ $fieldLabel?:'Isian' }}</label>
 @if($isImage)
 <img class="cms-image-preview" src="{{ \App\Support\SiteContent::image($value) }}" alt="Pratinjau gambar" data-preview>
 <select name="{{ $path }}" id="{{ $fieldId }}" data-image-select>
 @foreach($originals as $filename)<option value="{{ $filename }}" @selected($value===$filename)>{{ $filename }}</option>@endforeach
 @foreach($media as $asset)<option value="{{ $asset->path }}" @selected($value===$asset->path) data-url="{{ \App\Support\SiteContent::image($asset->path) }}">{{ $asset->name }}</option>@endforeach
 </select>
 @elseif(mb_strlen((string)$template)>110||in_array(last(explode('.',$keypath)),['body','description','text','story','mission','vision']))
 <textarea id="{{ $fieldId }}" name="{{ $path }}" rows="{{ mb_strlen((string)$template)>300?5:3 }}" maxlength="20000">{{ $value }}</textarea>
 @else
 <input id="{{ $fieldId }}" @if($section==='berita' && str_ends_with($keypath,'.category')) list="news-categories" @endif type="text" @required($section==='berita' && str_ends_with($keypath,'.title')) name="{{ $path }}" value="{{ $value }}" maxlength="20000" @if(in_array(last(explode('.',$keypath)),['id','slug'])) data-auto-id @endif>
 @endif</div>
 @endif
@endif
