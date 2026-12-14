@extends('partials.layout')
@section('title','Our Services - DE-FORT Tech and Health')
<style>
    .column2 {
        border-left: 0.313rem solid #dae9ff;
    }

    #process .row:hover {
        i {
            color: #007bff !important;
            font-size: 6rem !important;
        }

        .column2 {
            border-left: 0.4rem solid #007bff !important;
        }

        .hasText span {
            background-color: #007bff !important;
        }
    }

    @media (max-width: 991.98px) {
        .hasText {
            font-size: small;
        }

        .column2 {
            border-left: 0.313rem solid #dae9ff;
            border-bottom: none;
        }

        #process .row:hover i {
            color: #007bff !important;
            font-size: 6rem !important;
        }

        #contact-button {
            font-size: small;
            padding: 0% !important;
        }
    }
</style>
@section('content')
<section class="column px-md-4 px-3 mt-5">
    <div class="row d-flex justify-content-start reveal">
        <div class="col-8 col-sm-6">
            <div class="section-title d-flex align-items-center">
                <span class="line-divider d-inline-block me-3" style="background-color: #007bff; width:2.5rem; height:0.2rem;"></span>
                <h5><span class="fw-bold"> Our Services</span></h5>
            </div>
            <p>
            <h1><span style="color: #007bff;">Engineering</span> Excellence,</h1>
            <h1><span style="color: #007bff;">Built</span> to Last</h1>
            </p>
        </div>
    </div>
    <div class="section-subtitle col-lg-6 col-sm-10 mt-3 reveal">
        <p class="lead">
            Specialized engineering and construction solutions that transform complex
            challenges into sustainable, high-performance realities. From initial concept to
            final commissioning, we deliver precision across every discipline.
        </p>
    </div>
</section>

@if($services->isNotEmpty())
<section id="services" class="w-100 px-md-5 px-2 pt-5 mt-5">
    <div class="d-flex align-items-center gap-2 gap-md-3 reveal">
        <button type="button" class="btn btn-outline-primary rounded-circle flex-shrink-0 services-prev" aria-label="Previous">&larr;</button>

        <div class="flex-grow-1 overflow-hidden">
            <div class="services-track row gx-4 flex-nowrap overflow-auto py-2">
                @foreach($services as $service)
                <div class="services-slide col-6 col-lg-4">
                    <div class="card h-100 border-0 text-start shadow-sm" style="background-color: #f1f6ff;">
                        <div class="card-body p-3">
                            <div class="ratio ratio-4x3 mb-4">
                                <img src="{{ $service->image ? asset($service->image) : 'https://placehold.co/600x400?text=' . urlencode($service->title) }}"
                                     alt="{{ $service->title }}"
                                     class="w-100 h-100 object-fit-cover rounded">
                            </div>
                            <h5 class="card-title fw-bold text-primary mb-3">{{ $service->title }}</h5>
                            <p class="card-text small text-muted mb-0">{{ $service->description }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <button type="button" class="btn btn-outline-primary rounded-circle flex-shrink-0 services-next" aria-label="Next">&rarr;</button>
    </div>
</section>
@endif

<section class="w-100 column px-md-5 px-3 my-5" id="process">
    <div class=" d-flex flex-column justify-content-center align-items-center reveal">
        <div class=" section-title d-flex flex-row align-items-center reveal">
            <span class="line-divider d-inline-block me-3 align-self-center" style="background-color: #007bff; width:2.5rem; height:0.2rem;"></span>
            <h5><span class="fw-bold"> Our Process</span></h5>
        </div>
        <h1 class="mt-3 reveal"><span style="color: #007bff;">How We Work</span></h1>
        <p class="lead mt-3 reveal">Our proven, phased approach ensures predictable outcomes and
            minimizes risk at every stage.
        </p>
    </div>

    <div class="container-full mt-5 p-0 m-0 reveal">
        <div class="row" id="row-1">
            <div class="col-6 text-end column1 d-flex justify-content-end align-items-center pe-4">
                <i class="fa-solid fa-rotate" style="font-size: 4rem; color: #dae9ff"></i>
            </div>
            <div class="col-6 column2 justify-content-center align-items-center p-4 px-2 px-md-5 hasText pb-5">
                <span class="d-flex d-inline-block mb-3 justify-content-center align-items-center text-light" style=" height: 4rem; width: 4rem; border-radius: 50%; background-color: #dae9ff;">
                    <h4>1</h4>
                </span>
                <h4 class="text-primary mb-3">Project Discovery & Planning</h4>
                <p class="medium text-muted">We begin by understanding your vision, requirements, and project objectives.
                    Through site assessments, feasibility studies, and strategic planning, we establish a clear direction,
                    scope, and budget for your project.</p>
            </div>
        </div>

        <div class="row" id="row-2">
            <div class="col-6 d-flex row justify-content-end align-items-center p-4 px-2 px-md-4 hasText text-end column1">
                <span class="d-inline-block mb-3 d-flex justify-content-center align-items-center text-light" style=" height: 4rem; width: 4rem; border-radius: 50%; background-color: #dae9ff;">
                    <h4>2</h4>
                </span>
                <h4 class="text-primary mb-3 p-0">Design & Engineering</h4>
                <p class="medium text-muted p-0">Our architects and engineers transform ideas into practical, buildable solutions.
                    We develop detailed designs and technical plans, focusing on structural integrity, functionality, safety, and
                    cost efficiency.</p>
            </div>
            <div class="col-6 ms-4 ps-5 d-flex row text-start column1 d-flex justify-content-start align-items-center column2">
                <i class="fa-solid fa-pen-ruler" style="font-size: 4rem; color: #dae9ff"></i>
            </div>
        </div>

        <div class="row" id="row-3">
            <div class="col-6 text-end column1 d-flex justify-content-end align-items-center pe-4">
                <i class="fa-regular fa-paste" style="font-size: 4rem; color: #dae9ff"></i>
            </div>
            <div class="col-6 column2 justify-content-center align-items-center p-4 px-2 px-md-5 hasText pb-5">
                <span class="d-flex d-inline-block mb-3 justify-content-center align-items-center text-light" style=" height: 4rem; width: 4rem; border-radius: 50%; background-color: #dae9ff;">
                    <h4>3</h4>
                </span>
                <h4 class="text-primary mb-3">Execution & Construction</h4>
                <p class="medium text-muted">We bring the approved designs to life through coordinated construction and
                    project execution. Our team manages resources, site activities, and construction standards to support
                    efficient and quality-driven delivery.</p>
            </div>
        </div>

        <div class="row" id="row-4">
            <div class="col-6 d-flex row justify-content-end align-items-center p-4 px-2 px-md-4 hasText text-end column1">
                <span class="d-inline-block mb-3 d-flex justify-content-center align-items-center text-light" style=" height: 4rem; width: 4rem; border-radius: 50%; background-color: #dae9ff;">
                    <h4>4</h4>
                </span>
                <h4 class="text-primary mb-3 p-0">Quality Control & Project Oversight</h4>
                <p class="medium text-muted p-0">We monitor project progress, workmanship, and compliance with approved plans and safety
                    requirements. Through regular inspections and coordinated supervision, we maintain quality and address project
                    challenges proactively.</p>
            </div>
            <div class="col-6 ms-4 ps-5 d-flex row text-start column1 d-flex justify-content-start align-items-center column2">
                <i class="fa-solid fa-helmet-safety" style="font-size: 4rem; color: #dae9ff"></i>
            </div>
        </div>

        <div class="row" id="row-5">
            <div class="col-6 text-end column1 d-flex justify-content-end align-items-center pe-4">
                <i class="fa-solid fa-trophy" style="font-size: 4rem; color: #dae9ff"></i>
            </div>
            <div class="col-6 column2 justify-content-center align-items-center p-4 px-2 px-md-5 hasText pb-3">
                <span class="d-flex d-inline-block mb-3 justify-content-center align-items-center text-light" style=" height: 4rem; width: 4rem; border-radius: 50%; background-color: #dae9ff;">
                    <h4>5</h4>
                </span>
                <h4 class="text-primary mb-3">Completion & Handover</h4>
                <p class="medium text-muted">We complete final inspections, address outstanding requirements, and prepare the project
                    for handover. Relevant documentation and project information are provided to support a smooth transition to
                    occupancy or operation.</p>
            </div>
        </div>
    </div>
</section>

<section class="container-fullwidth" id="footerCTA">
    <div class="p-5 text-start reveal row" style="background-color: #dce9ff;">
        <div class="col-12 col-lg-6">
            <h2 class="mb-3 text-primary">Need Specialized Expertise?</h2>
            <p class="mb-4">Our team of licensed professionals is ready to tackle your most complex engineering challenges.</p>
        </div>
        <div class="col-12 col-lg-6 d-flex align-items-center justify-content-lg-end">
            <button onclick="window.location.href='/contact'" class="btn btn-outline-primary px-5 py-2 border-3">Contact Us <i class="bi bi-arrow-right text-primary"></i></button>
        </div>
    </div>
</section>
@endsection