{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0">
<channel>
    <title>{{ config('finance.company.name', 'Abhiyan Travel Agency') }} Blog</title>
    <link>{{ url('/blog') }}</link>
    <description>Travel stories, trekking guides, and destination updates.</description>
@foreach ($posts as $post)
    <item>
        <title><![CDATA[{{ $post->title }}]]></title>
        <link>{{ route('blog.show', $post->slug) }}</link>
        <guid>{{ route('blog.show', $post->slug) }}</guid>
        <description><![CDATA[{{ $post->excerpt }}]]></description>
        <pubDate>{{ optional($post->published_at)->toRfc2822String() }}</pubDate>
    </item>
@endforeach
</channel>
</rss>
