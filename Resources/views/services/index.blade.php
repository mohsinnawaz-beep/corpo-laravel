@extends('corporate::layouts.master')

@section('content')
    @php
        $services = [
            [
                'icon' => '<img src="'.getStorageUrl('images/corporate-images/TXB Logo.svg').'" height="60" class="w-auto">',
                'title' => 'Postal Mail Processing Service',
                'description' => '
                    <ul>
                        <li>Offsite 100% contraband-free mail processing service</li>
                        <li>Less than 1 per 10,000 scans error rate</li>
                        <li>Zero contraband guarantee</li>
                        <li>Free mail processing service for smaller county facilities</li>
                        <li>Free Postal mail tracking for family and friends</li>
                    </ul>
                '
            ],
            [
                'icon' => '<img src="'.getStorageUrl('images/corporate-images/family-logo.png').'" height="60" class="w-auto">',
                'title' => 'Digital Messaging System',
                'description' => '
                    <ul>
                        <li>Text Letters with Photos</li>
                        <li>Greeting cards</li>
                        <li>Kids Drawings</li>
                        <li>Video Clips</li>
                        <li>General Documents</li>
                        <li>Free Digital inmate reply service </li>
                        <li>Website and Mobile App Options</li>
                        <li>Discount Deals, Fast customer support and hassle-free refunds</li>
                    </ul>
                '
            ],
            [
                'icon' => '<img src="'.getStorageUrl('images/corporate-images/lemps.png').'" height="60" class="w-auto">',
                'title' => 'Postal Legal Processing Service',
                'description' => '
                    <ul>
                        <li>Sender Verification</li>
                        <li>Secure QR Cod es Tracking</li>
                        <li>Audit Trail and Mail Monitoring</li>
                        <li>Original Clean Mail Delivery</li>
                        <li>Legal Mail Policy Recommendations</li>
                        <li>Video Evidence Recording</li>
                        <li>Variable Mail Processing Options</li>
                        <li>Mail Processing Automation</li>
                        <li>Postal legal mail tracking</li>
                    </ul>
                '
            ],
            [
                'icon' => '<img src="'.getStorageUrl('images/corporate-images/lemps.png').'" height="60" class="w-auto">',
                'title' => 'Digital Legal Messaging System',
                'description' => '
                    <ul>
                        <li>Encrypted Emails & Dual Password Security</li>
                        <li>Secure Documents delivery & Remote Locking</li>
                        <li>Dual Dynamic Video Evidence Recording</li>
                        <li>Mail Processing and approval automation</li>
                        <li>Sender profile verification, customization and monitoring</li>
                        <li>Digital delivery interface for tablets & Kiosks</li>
                        <li>Digital and Printed Document Signature System</li>
                        <li>Two-way Communication Options</li>
                    </ul>
                '
            ],
            [
                'icon' => '<img src="'.getStorageUrl('images/corporate-images/publication.png').'" height="60" class="w-auto">',
                'title' => 'Books & Magazines Managed Ordering Service',
                'description' => '
                    <ul>
                        <li>Customer request handling by TextBehind staff</li>
                        <li>Publication sourcing from trusted sources</li>
                        <li>Content compliance check</li>
                        <li>Contraband-free publications delivered directly to the correctional facility</li>
                    </ul>
                '
            ],
            [
                'icon' => '<img src="'.getStorageUrl('images/corporate-images/dms.png').'" height="60" class="w-auto">',
                'title' => 'Educational Documents System',
                'description' => '
                    <ul>
                        <li>Affordable system to facilitate sending educational documents</li>
                        <li>Additional Source vetting service is available</li>
                        <li>Team Management system included</li>
                        <li>Mass Communication Ordering system is included</li>
                        <li>Digital delivery and printed mail options are supported</li>
                        <li>Volume Discounts are available</li>
                        <li>Statewide large order processing is supported</li>
                    </ul>
                '
            ],
            [
                'icon' => '<img src="'.getStorageUrl('images/corporate-images/CAMMP.svg').'"  height="60" class="w-auto">',
                'title' => 'Comprehensive Mail Management Software ',
                'description' => '
                    <p>TextBehind CAMMP is most likely the very best cloud-based mail management software system in the industry. This comprehensive system enables correctional facility staff to monitor and manage every aspect of postal and digital communications whether they’re routine or privileged. </p>
                    <p>
                        The system is also designed to uphold all attorney-client privilege rules to ensure that privileged mail is processed with utmost transparency and professionalism.
                    </p>
                    <p>
                        Now powered by Advanced Intelligence based features, the system is even more powerful than ever.
                    </p>
                '
            ],
            [
                'icon' => '<img src="'.getStorageUrl('images/corporate-images/custom-solution-icon.svg').'"  height="60" class="w-auto">',
                'title' => 'TextBehind Custom Solution',
                'description' => '
                <p>TextBehind systems and services are not just highly customizable, we also have the ability to design any additional functions or processes to accommodate a correctional facility’s unique needs. </p>
                <p class="font-weight-bolder mb-0">Customizations may include the following </p>
                    <ul>
                        <li>In-House or 3rd party systems integration</li>
                        <li>JMS software data exchange & API support</li>
                        <li>Variable mail handling, mail routing, forwarding, return to sender, notifications and mail storage</li>
                        <li>Hardware leasing, and hybrid model design</li>
                        <li>Data reporting, usage analysis and much more...</li>
                    </ul>
                ',
                'bgClass' => "bg-dark"
            ],
        ];
    @endphp


    @include('corporate::partials.common-components.hero-section',['heading1' => 'Service represents the heart of a brand',
        'heading2' => 'in the hearts of its customers.',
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
                .review-ribbon {
                        bottom: -16%;
                }
            }
            @media (max-width: 1025px) {
                .review-ribbon {
                    bottom: -15%;
                }
            }
            @media (min-width: 1025px) and (max-width: 1440px) {
                .review-ribbon {
                    bottom: -8.7%;
                }
            }
            @media (max-width: 768px) {
                .review-ribbon {
                    bottom: -17%;
                }
            }
        '])
    <div class="container gutter-b">
        <div class="row">
            <div class="col-md-8">
                <div class="card corporate-card gutter-b">
                    <div class="card-body">
                        <h2 class="text-txb-orange mb-4">
                            TextBehind® is one of the most customizable, practical and affordable systems on the market to eliminate contraband by 100% from postal mail for all correctional institutions.
                        </h2>
                        <p class="font-weight-bolder mb-6">
                            Click on the following systems and services to learn more:
                        </p>

                        <div class="row align-items-stretch">
                            @foreach ($services as $service)
                                <div class="col-md-6 mb-4">
                                    @include('corporate::partials.common-components.service-card', [
                                        'icon' => $service['icon'],
                                        'title' => $service['title'],
                                        'description' => $service['description'],
                                        'bgClass' => $service['bgClass'] ?? 'bg-white',
                                    ])
                                </div>
                            @endforeach
                            <div class="col-md-6">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                @include('corporate::partials.common-components.link-sidebar')
            </div>
        </div>
    </div>

@endsection
