@extends('_layouts.main')

@php
    $page->type = 'article';
@endphp

@section('body')
		<div class="container mx-auto mb-16 px-4 post">
					<div class="flex w-full flex-col pt-8 lg:pt-12">
						<a href="/blog" class="inline-block relative mb-12">&LeftArrow; Back to All Articles</a>
						<div class="w-full max-w-[900px] mx-auto flex flex-col">
							<h1 class="leading-none xl:text-7xl mx-auto">{{ $page->title }}</h1>
						</div>
					</div>
					<hr class="w-full max-w-[900px] mx-auto">
					<div class="mb-10 pb-4 mx-auto max-w-[900px]" v-pre>
							@yield('content')
							<hr>
							<ul class="flex gap-1 list-none mb-0">
								@if ($page->categories)
									@foreach ($page->categories as $i => $category)
											<li>
												<a
														href="{{ '/blog/categories/' . $category }}"
														title="View posts in {{ $category }}"
														class="inline-block opacity-65 hover:opacity-100 duration-150 leading-loose tracking-wide text-current border border-current uppercase text-xs font-normal rounded-lg mr-4 px-3 pt-px"
												>{{ $category }}</a>
											</li>
									@endforeach
								@endif
							</ul>
					</div>
			
					<nav class="flex justify-between text-sm md:text-base">
							<div>
									@if ($next = $page->getNext())
											<a href="{{ $next->getUrl() }}" title="Older Post: {{ $next->title }}">
													&LeftArrow; {{ $next->title }}
											</a>
									@endif
							</div>
			
							<div>
									@if ($previous = $page->getPrevious())
											<a href="{{ $previous->getUrl() }}" title="Newer Post: {{ $previous->title }}">
													{{ $previous->title }} &RightArrow;
											</a>
									@endif
							</div>
					</nav>
		</div>
@endsection
