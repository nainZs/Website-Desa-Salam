{{-- Tombol kontak desa. Hanya kontak yang sudah diisi di Admin > Pengaturan yang tampil. --}}
@php($contacts = \App\Support\SiteContent::contactLinks($cms))

@if($contacts)
    <ul class="contact-links">
        @foreach($contacts as $contact)
            <li>
                <a href="{{ $contact['url'] }}" @if($contact['external']) target="_blank" rel="noopener noreferrer" @endif>
                    @include('desa-salam.components.icon', ['icon' => $contact['icon']])
                    <span><small>{{ $contact['label'] }}</small> {{ $contact['text'] }}</span>
                </a>
            </li>
        @endforeach
    </ul>
@endif
