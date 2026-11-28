<?php

namespace App\Services;

use App\Models\Course;
use Illuminate\Support\Collection;

class SeoSchemaService
{
    public const DOMAIN = 'https://www.netcoder.in';
    public const SITE_NAME = 'NetCoder';
    public const TAGLINE = 'Learn • Build • Grow';
    public const REGION = 'Himachal Pradesh';
    public const CITY = 'Dharamshala';
    public const DISTRICT = 'Kangra';
    public const COUNTRY = 'India';
    public const PINCODE = '176215';

    /**
     * Master Educational Organization & Local Business Schema (JSON-LD)
     * Tailored for Dharamshala, Kangra, Himachal Pradesh & Pan-India Search Dominance
     */
    public static function getOrganizationSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => ['EducationalOrganization', 'LocalBusiness'],
            '@id' => self::DOMAIN . '/#organization',
            'name' => 'NetCoder - Institute of Advanced Technologies & Software Engineering',
            'alternateName' => [
                'NetCoder',
                'NetCoder Technology',
                'NetCoder Dharamshala',
                'NetCoder Kangra',
                'NetCoder Himachal Pradesh',
                'NetCoder Learning Platform',
            ],
            'url' => self::DOMAIN,
            'logo' => [
                '@type' => 'ImageObject',
                'url' => self::DOMAIN . '/images/logo.png',
                'width' => 300,
                'height' => 80,
                'caption' => 'NetCoder - Learn • Build • Grow',
            ],
            'image' => [
                self::DOMAIN . '/images/logo.png',
                self::DOMAIN . '/images/modernheroimg.jpg',
                self::DOMAIN . '/images/netcoder lab.jpg',
            ],
            'description' => 'NetCoder is the premier coding institute and advanced IT training academy in Dharamshala, Kangra, Himachal Pradesh and across India. Offering industry-certified courses in Full Stack Web Development, Data Science, Python AI, Cyber Security, Digital Marketing, and Cloud Computing with 100% placement support.',
            'slogan' => 'Learn • Build • Grow',
            'email' => 'contact@netcoder.in',
            'telephone' => '+91-98765-43210',
            'priceRange' => '₹₹',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Main Education Hub, Civil Lines',
                'addressLocality' => self::CITY,
                'addressRegion' => self::REGION,
                'postalCode' => self::PINCODE,
                'addressCountry' => 'IN',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => 32.2190,
                'longitude' => 76.3234,
            ],
            'openingHoursSpecification' => [
                [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                    'opens' => '09:00',
                    'closes' => '19:00',
                ],
            ],
            'areaServed' => [
                ['@type' => 'City', 'name' => 'Dharamshala'],
                ['@type' => 'AdministrativeArea', 'name' => 'Kangra'],
                ['@type' => 'AdministrativeArea', 'name' => 'Palampur'],
                ['@type' => 'City', 'name' => 'Shimla'],
                ['@type' => 'City', 'name' => 'Mandi'],
                ['@type' => 'State', 'name' => 'Himachal Pradesh'],
                ['@type' => 'Country', 'name' => 'India'],
            ],
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Tech & Software Training Programs',
                'itemListElement' => [
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Course', 'name' => 'Full Stack Web Development with AI']],
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Course', 'name' => 'Data Science & Machine Learning']],
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Course', 'name' => 'Data Analytics with Power BI & SQL']],
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Course', 'name' => 'Certified Ethical Hacking & Cyber Security']],
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Course', 'name' => 'Digital Marketing & AI Growth Hacking']],
                ],
            ],
            'sameAs' => [
                'https://facebook.com/netcoder',
                'https://instagram.com/netcoder',
                'https://linkedin.com/company/netcoder',
                'https://youtube.com/@netcoder',
                'https://twitter.com/netcoder_in',
            ],
        ];
    }

    /**
     * Dynamic Schema for a Single Course or Catalog
     */
    public static function getCourseSchema(Course $course): array
    {
        $price = $course->sale_price ?: ($course->price ?: 0);
        $url = self::DOMAIN . '/lms/courses/' . $course->slug;
        $thumb = $course->thumbnail 
            ? (str_starts_with($course->thumbnail, 'http') ? $course->thumbnail : self::DOMAIN . '/' . ltrim($course->thumbnail, '/'))
            : self::DOMAIN . '/images/full-stact-development.png';

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Course',
            'name' => $course->title,
            'description' => strip_tags($course->subtitle ?: $course->description ?: $course->title),
            'provider' => [
                '@type' => 'EducationalOrganization',
                'name' => 'NetCoder',
                'sameAs' => self::DOMAIN,
            ],
            'url' => $url,
            'image' => $thumb,
            'courseCode' => $course->slug,
            'educationalCredentialAwarded' => 'NetCoder Certificate of Excellence & Verified Credential',
            'hasCourseInstance' => [
                '@type' => 'CourseInstance',
                'courseMode' => ['Online', 'Blended', 'Onsite'],
                'courseWorkload' => 'PT' . ($course->duration_weeks ?: 12) . 'W',
                'location' => [
                    '@type' => 'Place',
                    'name' => 'NetCoder Learning Center, Dharamshala, Kangra, HP',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressLocality' => self::CITY,
                        'addressRegion' => self::REGION,
                        'addressCountry' => 'IN',
                    ],
                ],
            ],
            'offers' => [
                '@type' => 'Offer',
                'price' => (string) $price,
                'priceCurrency' => 'INR',
                'availability' => 'https://schema.org/InStock',
                'validFrom' => now()->startOfYear()->toIso8601String(),
                'url' => $url,
            ],
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => '4.9',
                'reviewCount' => '142',
                'bestRating' => '5',
                'worstRating' => '1',
            ],
        ];
    }

    /**
     * Regional FAQ Schema for Local SEO ranking in Himachal Pradesh & India
     */
    public static function getFaqSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => [
                [
                    '@type' => 'Question',
                    'name' => 'Which is the best institute for coding and web development in Dharamshala and Kangra, Himachal Pradesh?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'NetCoder (netcoder.in) is recognized as the leading tech education academy in Dharamshala, Kangra, Himachal Pradesh, offering hands-on training in Full Stack Development, Data Science, Python AI, Ethical Hacking, and Digital Marketing with 100% placement support and live projects.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Does NetCoder offer online courses for students across India?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Yes! NetCoder provides live mentor-led interactive online bootcamps, coding challenges, LMS portals, and recorded sprints accessible anywhere across India with dedicated mentor doubt-solving and verified tamper-proof certificates.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Are NetCoder course certificates verified and recognized by IT companies?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Every NetCoder certificate comes with a unique cryptographic verification ID and QR code that can be verified online by recruiters, startups, and multinational IT companies worldwide.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'What placement assistance does NetCoder provide in Himachal Pradesh?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'NetCoder has tied up with over 50+ hiring partners in Chandigarh, Mohali, Noida, Delhi NCR, Bangalore, and local tech hubs in Himachal Pradesh. We offer mock interviews, portfolio building, resume workshops, and direct placement drives.',
                    ],
                ],
            ],
        ];
    }

    /**
     * WebSite & SearchAction Schema
     */
    public static function getWebsiteSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'url' => self::DOMAIN,
            'name' => 'NetCoder - Learn • Build • Grow',
            'description' => 'Best Online & Offline Coding Courses in Dharamshala, Kangra, Himachal Pradesh & India',
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => self::DOMAIN . '/lms/courses?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }
}
