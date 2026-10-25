<ol class="toc-list">
    @foreach ($sections as $section)
        <li>
            <a class="toc-list__link" href="#{{ $section['id'] }}" data-toc-link>
                <span class="toc-list__num" aria-hidden="true">{{ \App\Support\Blog::faDigits($loop->iteration) }}</span>
                <span class="toc-list__text">{{ $section['title'] }}</span>
            </a>
        </li>
    @endforeach
</ol>
