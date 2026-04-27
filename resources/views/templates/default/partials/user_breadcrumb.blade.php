<div class="dashboard__banner" style="background-image: url({{ getImage('assets/images/frontend/breadcrumb/'.getContent('breadcrumb.content',true)->data_values->dashboard_breadcrumb) }})">
    <div class="container-fluid px-3 py-4">
        <div class="row g-4 justify-content-center">
            <div class="col-lg-10">
                <h1 class="mt-0 text--white">{{ __($pageTitle) }}</h1>
            </div>
        </div>
    </div>
</div>
