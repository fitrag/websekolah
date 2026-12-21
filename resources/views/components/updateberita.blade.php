<div class="mb-4">
    <div class="info-box">
        <i class="bx bx-link"></i>
        <h3>Update Berita</h3>

        <br>
        @foreach($berita as $item)
            <div class="media my-3">
                <img class="rounded mr-3" src=" {{ asset('images/berita/' . $item->foto1) }}"
                    style="height:60px; width:60px; object-fit: cover; object-position: center;" alt="">
                <div class="media-body">
                    <div>
                        <a href="{{ url('show/' . $item->id)}}"> {{  Str::limit(strip_tags($item->title), 20)}}</a>
                    </div>
                    {{date('d-M-Y', strtotime($item->edit_at))}}

                </div>
            </div>
        @endforeach
    </div>
</div>