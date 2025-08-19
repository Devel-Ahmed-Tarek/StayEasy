@extends('layouts.front')

@section('content')

   <!-- ============================ Page Title Start================================== -->
   <div class="page-title">
	<div class="container">
		<div class="row">
			<div class="col-lg-12 col-md-12">

				<h2 class="ipt-title">{{$page->title}}</h2>
				
			</div>
		</div>
	</div>
</div>
<!-- ============================ Page Title End ================================== -->


<section class="about-section pt-100 pb-50">
	<div class="container">
		<div class="row gy-5">
			<div class="col-lg-12">
				<div class="about-content">
					<div class="section-title">
						<p>
							@php
							echo $page->details;
							@endphp
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

@endsection