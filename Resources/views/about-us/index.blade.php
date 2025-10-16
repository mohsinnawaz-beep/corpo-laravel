@extends('corporate::layouts.master')

@section('content')
    @include('corporate::partials.common-components.hero-section',['heading1' => 'Management is doing things right, ',
        'heading2' => 'Leadership is doing the right things.',
        'Guide'=> '<h4 class="font-weight-bolder text-uppercase mb-0">The proof is in the data:</h4>',
        'ResultHeadStyle' => '
            .result-head-1 .result-container {
                    clip-path: polygon(100% 0, 100% 100%, 70.4% 100%, 119.3% 95%, 89% 102%, 51% 100%, 0 100%, 0% 70%, 0% 35%, 0 0);
                    border-radius: 40px 10px 10px 10px !important;
            }
            @media (min-width: 1440px) and (max-width: 1680px) {
            .result-head-1 .result-container {
                    clip-path: polygon(0 0, 61% 0, 67% 58%, 72.5% 102%, 0 100%, 0 50%);
                }
            }
            @media (min-width: 1681px) and (max-width: 1920px) {
                .result-head-1 .result-container {
                    clip-path: polygon(0 0, 70% 0, 79% 61%, 85% 102%, 0 100%, 0 50%);
                }
            }
            @media (min-width: 1921px) and (max-width: 2560px) {
                .result-head-1 .result-container {
                    clip-path: polygon(0 0, 63% 0, 73% 68%, 78% 102%, 0 100%, 0 50%);
                }
            }
        '])

    <div class="container gutter-b">
        <div class="row">

            <div class="col-md-8">
                <div class="card corporate-card gutter-b">
                    <div class="card-body">
                        <h2 class="text-txb-orange mb-4">
                            About TextBehind®
                        </h2>
                        <p class="font-weight-bolder">
                            Our mission includes the following objectives:
                        </p>
                        <ul class="text-txb-orange">
                            <li>
                                Eliminate contraband to protect the lives of the correctional officers and the incarcerated individuals.
                            </li>
                            <li>
                                Reduce the communication gap by providing family & friends with a convenient, easy-to-use, and affordable method of communication as an alternative to postal mail.
                            </li>
                            <li>
                                Ease emotional pain for the loved ones caused by incarceration.
                            </li>
                            <li>
                                Become a reliable bridge between educators and incarcerated individuals for their personal growth.
                            </li>
                            <li>
                                Promote advancements in security and safety in corrections and other public safety sectors.
                            </li>
                            <li>
                                Create re-entry opportunities to help reduce recidivism.
                            </li>
                        </ul>
                        <p>
                            In 2021, despite the challenges caused by the global COVID-19 pandemic, TextBehind® continued to expand nationwide across multiple state departments of corrections and county correctional facilities. We also focused on building partnerships and collaborative relationships in the private sector. The collective effort continues to promote TextBehind® vision, and with our partners, we continue to connect countless new relationships every day.
                        </p>
                        <p class="font-weight-bolder mb-0">
                            Leadership
                        </p>
                        <p>
                            TextBehind® is a team of highly experienced and talented individuals who are compassionate about public safety, family values and social advancements. We are also supported by a group of advisors, industry partners, and directors who understand how important consistent communication is.
                        </p>
                        <p>
                            Therefore, leading a team of such contributors is a privilege.
                        </p>
                        <p class="font-weight-bolder mb-0">
                            Leadership
                        </p>
                        <p>
                            President & CEO, TextBehind, Inc
                        </p>
                        <p>
                            As the co-founder, Mr. Rana has been serving in this capacity and is responsible for technological innovations, brand development, and client relations. Formerly, he worked with the UNHCR (The United Nations High Commissioner for Refugees), the U.S. Pentagon and global conglomerates to gain the knowledge and experience necessary to lead a socially and historically critical project such as TextBehind. His accolades include a long list of successful global corporations and multiple awards globally.
                        </p>
                        <p>
                            In his personal capacity, Mr. Rana carries a passion for philanthropy, foster care, design and mountaineering.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                @include('corporate::partials.common-components.link-sidebar')
            </div>
        </div>
    </div>
@endsection
