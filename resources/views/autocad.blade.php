@extends('layouts.app')

@section('title', 'AutoCAD Course in Dharamshala | CAD Training at Netcoder Technology')
@section('meta_description', 'Join Netcoder Technology’s AutoCAD Course in Dharamshala and learn 2D drafting, 3D modeling, CAD design, rendering, and technical drawing with practical training and real-world projects.')
@section('canonical')
    <link rel="canonical" href="https://www.netcoder.in/autocad/">
@endsection

@section('schema')
<script type="application/ld+json">
@verbatim
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "AutoCAD Course & Training",
  "description": "Professional AutoCAD training program covering 2D drafting, 3D modeling, CAD design, rendering, and technical drawing with practical learning.",
  "provider": {
    "@type": "Organization",
    "name": "Netcoder Technology",
    "sameAs": "https://www.netcoder.in/"
  }
}
@endverbatim
</script>
<script type="application/ld+json">
@verbatim
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What will I learn in the AutoCAD course?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "You will learn 2D drafting, 3D modeling, floor planning, rendering, technical drawing, and practical AutoCAD tools used in engineering and design industries."
      }
    },
    {
      "@type": "Question",
      "name": "Who can join this AutoCAD training program?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "This course is suitable for students, engineers, architects, interior designers, diploma holders, and mechanical engineering learners interested in CAD design and drafting."
      }
    }
  ]
}
@endverbatim
</script>
<script type="application/ld+json">
@verbatim
{
 "@context": "https://schema.org",
 "@type": "BreadcrumbList",
 "itemListElement": [
   {
     "@type": "ListItem",
     "position": 1,
     "name": "Home",
     "item": "https://www.netcoder.in/"
   },
   {
     "@type": "ListItem",
     "position": 2,
     "name": "Courses",
     "item": "https://www.netcoder.in/courses/"
   },
   {
     "@type": "ListItem",
     "position": 3,
     "name": "AutoCAD Course",
     "item": "https://www.netcoder.in/autocad.html/"
   }
 ]
}
@endverbatim
</script>
@endsection


@section('content')
<div class="course-single container">
        <div>
            <img src="{{ asset('images/') }}/auto-cad.png" alt="Auto CAD">
        </div>
        <div>
            <h1><span>AutoCAD Course & Training in Dharamshala</span></h1>
            <p>Learn professional 2D and 3D drafting skills with Netcoder Technology’s AutoCAD Course in Dharamshala. This practical training program is designed for students, engineers, architects, interior designers, and mechanical engineering learners who want to build expertise in computer-aided design and technical drafting.

The course covers AutoCAD fundamentals, 2D drafting, 3D modeling, floor planning, dimensioning, rendering, and technical drawing techniques through hands-on projects and real-world practice. With expert mentorship and practical learning, students gain the confidence to work on architectural, civil, interior, and mechanical design projects professionally.</p>
            <a href="#" onclick="openBox()" class="color-btn">Book Demo class</a>
        </div>
    </div>
    <!-- Course Outline -->
    <div class="course-outline container">
        <div class="headings">
            <h2><span>Course outline</span></h2>
            <small>This is our course outline you can check below</small>
        </div>
        <div class="col">
            <!-- course outline main -->
            <ul>
                <li>
                    <h4>1.</h4>
                    <div>
                        <h4>Getting Started With Autocad</h4>
                        <small>Getting started with AutoCAD involves installing the software, familiarizing yourself
                            with the user interface and basic tools, and beginning to create simple 2D or 3D drawings.
                            This typically includes learning how to navigate the workspace, draw basic shapes, apply
                            dimensions, and use editing commands to modify objects. As you progress, you can explore
                            more advanced features and techniques to enhance your design skills and productivity with
                            AutoCAD.</small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>2.</h4>
                    <div>
                        <h4>Basic Drawing & Edititng Commands</h4>
                        <small>Basic drawing commands in AutoCAD include tools for creating geometric shapes such as
                            lines, circles, arcs, rectangles, and polygons. Editing commands allow users to modify these
                            objects by moving, rotating, scaling, stretching, copying, and mirroring them. Additionally,
                            commands for trimming, extending, filleting, chamfering, and offsetting are used to refine
                            and adjust the geometry of objects in drawings.</small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>3.</h4>
                    <div>
                        <h4>Project- Creating A Simple Project</h4>
                        <small>Creating a simple drawing in AutoCAD involves starting a new project, setting up drawing
                            parameters like units and scale, drawing basic shapes using commands like Line, Circle, and
                            Rectangle, and then editing and refining those shapes using commands like Move, Rotate, and
                            Trim. </small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>4.</h4>
                    <div>
                        <h4>Drawing Precision in Autocad</h4>
                        <small>AutoCAD offers precise drawing capabilities, allowing users to create and manipulate
                            objects with high accuracy. It provides tools for specifying exact dimensions, angles, and
                            positions of objects, ensuring that designs meet precise requirements. This precision is
                            crucial for creating detailed technical drawings and ensures consistency and accuracy in
                            design work.</small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>5.</h4>
                    <div>
                        <h4>Making Changes IN Your Drawing</h4>
                        <small>
                            Making changes in your drawing in AutoCAD involves using editing commands to modify existing
                            objects. These commands enable you to move, rotate, scale, stretch, trim, extend, or modify
                            the properties of objects, such as their color or thickness.</small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>6.</h4>
                    <div>
                        <h4>Organizing Your Drawing With Layers</h4>
                        <small>Organizing your drawing with layers in AutoCAD involves structuring your design by
                            grouping similar objects together on separate layers. Each layer can contain specific types
                            of objects or elements, making it easier to control visibility, manage complexity, and make
                            edits to the drawing. </small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>7.</h4>
                    <div>
                        <h4>
                            Advanced Object Types
                        </h4>
                        <small>AutoCAD Advanced Object Types refer to complex geometric entities beyond basic shapes
                            like lines and circles. These include objects like splines, polylines, blocks, and hatches,
                            which offer more advanced functionality and flexibility in design.</small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>8.</h4>
                    <div>
                        <h4>Getting Information From Your Drawing</h4>
                        <small>In AutoCAD, getting information from your drawing involves using commands to retrieve
                            data about objects, such as their properties, dimensions, and relationships.
                        </small>
                    </div>
                </li>
                <!--  -->
                <!--  -->
                <li>
                    <h4>9.</h4>
                    <div>
                        <h4>Advanced Editing Commands</h4>
                        <small>AutoCAD Advanced Editing Commands are powerful tools for modifying and refining designs
                            efficiently. These commands go beyond basic editing functions and include tools for complex
                            operations such as arraying, mirroring, offsetting, filleting, chamfering, and trimming
                            objects. Additionally, commands like JOIN, PEDIT, and SPLINE enable users to manipulate and
                            edit complex geometric entities with precision.
                        </small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>10.</h4>
                    <div>
                        <h4>Inserting Block</h4>
                        <small>Inserting blocks in AutoCAD involves incorporating pre-defined groups of objects into
                            your drawing. These blocks can represent anything from furniture symbols to complex
                            architectural elements. Using the INSERT command, you can place blocks at specific locations
                            in your drawing.
                        </small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>11.</h4>
                    <div>
                        <h4>Setting Up A Layout</h4>
                        <small>Setting up a layout in AutoCAD involves creating a drawing sheet with specific dimensions
                            and settings for printing or presentation purposes. This includes defining the paper size,
                            scale, and viewport arrangement. Layouts typically include title blocks, borders, and
                            annotations to convey information about the drawing.
                        </small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>12.</h4>
                    <div>
                        <h4>Text</h4>
                        <small>Text in AutoCAD refers to the feature that allows users to add annotations, labels,
                            dimensions, and other textual information to their drawings. It enables communication of
                            important details, such as labels for components, dimensions for measurements, or notes for
                            instructions. AutoCAD provides various text styles, sizes, fonts, and formatting options to
                            customize the appearance of text within drawings.
                        </small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>13.</h4>
                    <div>
                        <h4>Planning Drawing</h4>
                        <small>In AutoCAD, a planning drawing is a type of technical illustration used to visualize and
                            communicate architectural or engineering plans. It typically includes floor plans,
                            elevations, sections, and other views that represent the spatial layout and design of a
                            building or structure. Planning drawings serve as a blueprint for construction projects,
                            guiding architects, engineers, and builders in the execution of their plans.
                        </small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>14.</h4>
                    <div>
                        <h4>Hatching</h4>
                        <small>Hatching in AutoCAD involves filling enclosed areas with patterns or solid colors to
                            represent different materials, textures, or construction elements in a drawing. It's
                            commonly used in architectural and engineering designs to indicate materials like concrete,
                            brick, or wood, or to differentiate between areas like walls, floors, or roofs. Hatching
                            enhances the clarity and readability of drawings by visually distinguishing between various
                            elements and components.

                        </small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>15.</h4>
                    <div>
                        <h4>Elevation Drawing</h4>
                        <small>An elevation drawing in AutoCAD provides a vertical representation of a building or
                            structure, typically showing one side of the object as viewed from a specific viewpoint. It
                            displays the vertical dimensions, proportions, and details of the exterior surfaces, such as
                            walls, windows, doors, and architectural features.
                        </small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>16.</h4>
                    <div>
                        <h4>Isometric View</h4>
                        <small>An isometric view in AutoCAD is a three-dimensional representation of an object or scene
                            where all three principal axes are equally foreshortened, creating a distorted but
                            proportionate appearance. Unlike perspective views, where objects appear smaller as they
                            recede into the distance, in an isometric view, objects retain their size regardless of
                            their distance from the viewer.
                        </small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>17.</h4>
                    <div>
                        <h4>Printing Your Drawing</h4>
                        <small>Printing your drawing in AutoCAD involves generating a physical copy of your digital
                            design on paper or other media. It typically requires setting up a layout with appropriate
                            paper size, scale, and settings for printing. Once the layout is prepared, you can use the
                            plot or print command to send the drawing to a printer or plotter device.
                        </small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>18.</h4>
                    <div>
                        <h4>Getting Started With 3D</h4>
                        <small>Getting started with 3D in AutoCAD involves transitioning from 2D drafting to creating
                            three-dimensional models. This typically includes learning basic 3D modeling techniques such
                            as extrusion, lofting, and revolving to create simple 3D shapes. Additionally, familiarizing
                            yourself with navigation tools like Orbit, Pan, and Zoom is crucial for navigating and
                            viewing your 3D models from different perspectives.
                        </small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>19.</h4>
                    <div>
                        <h4>
                            Creating Solid Models
                        </h4>
                        <small>Creating solid models in AutoCAD involves generating three-dimensional objects with
                            volume and mass using a variety of modeling techniques. This includes extruding 2D shapes to
                            add depth, revolving profiles around an axis to form solids, and performing Boolean
                            operations such as union, subtraction, and intersection to combine or modify existing
                            solids.
                        </small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>20.</h4>
                    <div>
                        <h4>
                            Mesh Modeling
                        </h4>
                        <small>Mesh modeling in AutoCAD involves creating three-dimensional objects using a network of
                            interconnected vertices, edges, and faces. It allows for the creation of complex organic
                            shapes or irregular geometries by manipulating the vertices and edges of the mesh.
                        </small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>21.</h4>
                    <div>
                        <h4>
                            Rendering And Animating Designs
                        </h4>
                        <small>Rendering and animating designs in AutoCAD involves creating photorealistic
                            visualizations and dynamic presentations of your 3D models. Rendering generates high-quality
                            images by simulating the behavior of light and materials in a scene, producing realistic
                            shadows, reflections, and textures. Animation involves creating sequences of images or
                            videos to demonstrate the functionality or assembly process of a design.
                        </small>
                    </div>
                </li>
                <!--  -->



            </ul>
            <!-- brochure form -->
            <div class="brochure-form">
                <div class="form">
                    <h4>Eligibility</h4>
                    <p>12th , Equivalent and Above (1 year, 6 months & 3 monts course)</p>
                </div>
                <!--  -->
                <form onsubmit="sendFormData(); return false;" class="form">
                    <h4>Download Course Brochure</h4>
                    <div>
                        <div class="inputs">
                            <label for="name">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M8 0C9.06087 0 10.0783 0.421427 10.8284 1.17157C11.5786 1.92172 12 2.93913 12 4C12 5.06087 11.5786 6.07828 10.8284 6.82843C10.0783 7.57857 9.06087 8 8 8C6.93913 8 5.92172 7.57857 5.17157 6.82843C4.42143 6.07828 4 5.06087 4 4C4 2.93913 4.42143 1.92172 5.17157 1.17157C5.92172 0.421427 6.93913 0 8 0ZM8 10C12.42 10 16 11.79 16 14V16H0V14C0 11.79 3.58 10 8 10Z"
                                        fill="#ff5532" />
                                    <defs>
                                        <linearGradient id="paint0_linear_219_95" x1="8" y1="0" x2="8" y2="16"
                                            gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#FF8552" />
                                            <stop offset="1" stop-color="#FF4E4E" />
                                        </linearGradient>
                                    </defs>
                                </svg>

                            </label>
                            <input type="text" name="name" id="name" placeholder="enter Your name"
                                onfocus="this.placeholder = '' " onblur="this.placeholder = 'Enter Your Name'">
                        </div>
                        <!--  -->
                        <div class="inputs">
                            <label for="number"><svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M12.8205 15.9999C12.1233 15.9999 11.1438 15.7477 9.67704 14.9284C7.89346 13.9284 6.5139 13.0052 4.73996 11.2362C3.02961 9.52728 2.1973 8.42084 1.03242 6.30153C-0.283565 3.90864 -0.0592336 2.65434 0.191532 2.11827C0.490164 1.47754 0.930969 1.09432 1.50073 0.713963C1.82435 0.501973 2.16682 0.32025 2.52379 0.171099C2.55952 0.155742 2.59274 0.141099 2.62239 0.127884C2.79921 0.0482406 3.06712 -0.0721179 3.40648 0.056455C3.63295 0.141456 3.83513 0.315387 4.15163 0.627891C4.80069 1.2679 5.68766 2.69327 6.01486 3.39328C6.23455 3.86507 6.37994 4.1765 6.3803 4.52579C6.3803 4.93473 6.17454 5.25009 5.92485 5.59045C5.87805 5.65438 5.83161 5.71545 5.7866 5.77474C5.51476 6.13189 5.45511 6.2351 5.4944 6.41939C5.57406 6.78975 6.16811 7.89226 7.14438 8.8662C8.12065 9.84015 9.19159 10.3966 9.56345 10.4759C9.75563 10.5169 9.86101 10.4548 10.2297 10.1734C10.2825 10.133 10.3368 10.0912 10.3936 10.0494C10.7744 9.76622 11.0752 9.56586 11.4746 9.56586H11.4767C11.8243 9.56586 12.1218 9.71657 12.6148 9.96515C13.2578 10.2894 14.7263 11.1648 15.3703 11.8145C15.6836 12.1302 15.8583 12.3316 15.9437 12.5577C16.0723 12.898 15.9512 13.1648 15.8722 13.3434C15.859 13.373 15.8444 13.4055 15.829 13.4416C15.6787 13.7979 15.4958 14.1396 15.2828 14.4623C14.9031 15.0302 14.5184 15.4699 13.8761 15.7688C13.5463 15.9248 13.1854 16.0038 12.8205 15.9999Z"
                                        fill="#ff5532" />
                                    <defs>
                                        <linearGradient id="paint0_linear_219_97" x1="8" y1="0" x2="8" y2="16"
                                            gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#FF8552" />
                                            <stop offset="1" stop-color="#FF4E4E" />
                                        </linearGradient>
                                    </defs>
                                </svg>
                            </label>
                            <input type="tel" name="number" id="number" placeholder="enter mobile number"
                                onfocus="this.placeholder = '' " onblur="this.placeholder = 'Enter Mobile Number'">
                        </div>
                        <!--  -->
                        <div class="inputs">
                            <label for="email"><svg width="16" height="13" viewBox="0 0 16 13" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M16 2.828V10.4C16 11.0122 15.7661 11.6012 15.3462 12.0466C14.9262 12.492 14.3519 12.7601 13.7408 12.796L13.6 12.8H2.4C1.78783 12.8 1.19879 12.5661 0.753391 12.1462C0.307994 11.7262 0.039914 11.1519 0.00400009 10.5408L0 10.4V2.828L7.556 7.8656L7.6488 7.9184C7.75816 7.97184 7.87828 7.99961 8 7.99961C8.12172 7.99961 8.24184 7.97184 8.3512 7.9184L8.444 7.8656L16 2.828Z"
                                        fill="#ff5532" />
                                    <path
                                        d="M13.6004 0C14.4644 0 15.222 0.456 15.6444 1.1416L8.00044 6.2376L0.356445 1.1416C0.557029 0.815814 0.832616 0.542721 1.16021 0.345106C1.48781 0.147491 1.85791 0.031085 2.23965 0.00559998L2.40045 0H13.6004Z"
                                        fill="#ff5532" />
                                    <defs>
                                        <linearGradient id="paint0_linear_219_99" x1="8" y1="2.828" x2="8" y2="12.8"
                                            gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#FF8552" />
                                            <stop offset="1" stop-color="#FF4E4E" />
                                        </linearGradient>
                                        <linearGradient id="paint1_linear_219_99" x1="8.00045" y1="0" x2="8.00045"
                                            y2="6.2376" gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#FF8552" />
                                            <stop offset="1" stop-color="#FF4E4E" />
                                        </linearGradient>
                                    </defs>
                                </svg>
                            </label>
                            <input type="email" name="email" id="email" placeholder="Enter Email Address"
                                onfocus="this.placeholder = '' " onblur="this.placeholder = 'Enter Email Address'"
                                autocapitalize="none" autocorrect="off" spellcheck="false" autocomplete="email"
                                style="text-transform: lowercase;" inputmode="email">


                        </div>
                        <button class="color-btn">Download Brochure</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--  -->
    <!-- Recomended courses  -->
    <section class="courses-moving container">
        <h2 class="recommendedcourses-heading">Recommended <span>courses</span></h2>
        <!-- TOP ROW -->
        <div class="course-track track-left">

            <div class="course-row">

                <a href="{{ url('/foundation-graphic') }}" class="color-btn">Graphic Designing</a>
                <a href="{{ url('/web-designing') }}" class="color-btn">Web Designing</a>
                <a href="{{ url('/ui-ux') }}" class="color-btn">UI & UX Design</a>
                <a href="{{ url('/animation') }}" class="color-btn">2D / 3D Animation</a>
                <a href="{{ url('/motion-graphics') }}" class="color-btn">Motion Graphics</a>
                <a href="{{ url('/graphic-and-web-designing') }}" class="color-btn">Graphics & Web Designing</a>
                <a href="{{ url('/digital-content-creator') }}" class="color-btn">Digital Content Creator</a>
                <a href="{{ url('/autocad') }}" class="color-btn">Auto CAD</a>
                <a href="{{ url('/web-development') }}" class="color-btn">Web Development</a>
                <a href="{{ url('/fullstack-web-development') }}" class="color-btn">Full Stack Development</a>
            </div>

            <div class="course-row">
                <a href="{{ url('/foundation-graphic') }}" class="color-btn">Graphic Designing</a>
                <a href="{{ url('/web-designing') }}" class="color-btn">Web Designing</a>
                <a href="{{ url('/ui-ux') }}" class="color-btn">UI & UX Design</a>
                <a href="{{ url('/animation') }}" class="color-btn">2D / 3D Animation</a>
                <a href="{{ url('/motion-graphics') }}" class="color-btn">Motion Graphics</a>
                <a href="{{ url('/graphic-and-web-designing') }}" class="color-btn">Graphics & Web Designing</a>
                <a href="{{ url('/digital-content-creator') }}" class="color-btn">Digital Content Creator</a>
                <a href="{{ url('/autocad') }}" class="color-btn">Auto CAD</a>
                <a href="{{ url('/web-development') }}" class="color-btn">Web Development</a>
                <a href="{{ url('/fullstack-web-development') }}" class="color-btn">Full Stack Development</a>
            </div>

        </div>


        <!-- CENTER ROW -->
        <div class="course-track track-right">

            <div class="course-row">
                <a href="{{ url('/mern-stack') }}" class="color-btn">MERN Stack</a>
                <a href="{{ url('/mean-stack') }}" class="color-btn">MEAN Stack</a>
                <a href="{{ url('/php-training') }}" class="color-btn">PHP Training</a>
                <a href="{{ url('/wordpress') }}" class="color-btn">WordPress</a>
                <a href="{{ url('/digital-marketing') }}" class="color-btn">Digital Marketing</a>
                <a href="{{ url('/social-media-marketing') }}" class="color-btn">Social Media Marketing</a>
                <a href="{{ url('/seo-course') }}" class="color-btn">SEO Course</a>
                <a href="{{ url('/business-analytics') }}" class="color-btn">Data Science</a>
                <a href="{{ url('/data-science-machine-learning') }}" class="color-btn">Machine Learning</a>
                <a href="{{ url('/cyber-security') }}" class="color-btn">Cyber Security</a>
            </div>

            <div class="course-row">
                <a href="{{ url('/mern-stack') }}" class="color-btn">MERN Stack</a>
                <a href="{{ url('/mean-stack') }}" class="color-btn">MEAN Stack</a>
                <a href="{{ url('/php-training') }}" class="color-btn">PHP Training</a>
                <a href="{{ url('/wordpress') }}" class="color-btn">WordPress</a>
                <a href="{{ url('/digital-marketing') }}" class="color-btn">Digital Marketing</a>
                <a href="{{ url('/social-media-marketing') }}" class="color-btn">Social Media Marketing</a>
                <a href="{{ url('/seo-course') }}" class="color-btn">SEO Course</a>
                <a href="{{ url('/business-analytics') }}" class="color-btn">Data Science</a>
                <a href="{{ url('/data-science-machine-learning') }}" class="color-btn">Machine Learning</a>
                <a href="{{ url('/cyber-security') }}" class="color-btn">Cyber Security</a>
            </div>

        </div>


        <!-- BOTTOM ROW -->
        <div class="course-track track-right">

            <div class="course-row">
                <a href="{{ url('/ethical-hacking') }}" class="color-btn">Ethical Hacking</a>
                <a href="{{ url('/software-engineering') }}" class="color-btn">Software Engineering Python</a>
                <a href="{{ url('/system-design') }}" class="color-btn"> Design & Operating Systems</a>
                <a href="{{ url('/system-design') }}" class="color-btn">Operating Systems</a>
                <a href="{{ url('/data-structures') }}" class="color-btn">Algorithm & Data Structures in Python</a>
                <a href="{{ url('/data-structures') }}" class="color-btn">Data Structures Python</a>
                 <!-- <a href="#" onclick="openBox(); return false;" class="color-btn">App Development</a> -->
            </div>

            <div class="course-row">
                <a href="{{ url('/ethical-hacking') }}" class="color-btn">Ethical Hacking</a>
                <a href="{{ url('/software-engineering') }}" class="color-btn">Software Engineering Python</a>
                <a href="{{ url('/system-design') }}" class="color-btn"> Design & Operating Systems</a>
                <a href="{{ url('/system-design') }}" class="color-btn">Operating Systems</a>
                <a href="{{ url('/data-structures') }}" class="color-btn">Algorithm & Data Structures in Python</a>
                <a href="{{ url('/data-structures') }}" class="color-btn">Data Structures Python</a>
                 <!-- <a href="#" onclick="openBox(); return false;" class="color-btn">App Development</a> -->
            </div>

        </div>
    </section>
    <!-- FAQs -->
    <div class="accordion container">
        <div class="headings">
            <h2>Frequently Asked <span>Questions</span></h2>
            <small>Find answers about our AutoCAD training program, practical learning approach, CAD software skills, eligibility, career opportunities, certification, and how Netcoder Technology helps students build industry-ready design expertise.</small>
        </div>
        <div class="accordion-item">
            <div class="accordion-header active">
                <h5>What will I learn in the AutoCAD course?</h5>
            </div>
            <div class="accordion-content show">
                <p>You will learn 2D drafting, 3D modeling, floor planning, technical drawing, dimensioning, rendering, and practical AutoCAD tools used in engineering and design industries.</p>
            </div>
        </div>
        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Who can join this AutoCAD training program?</h5>
            </div>
            <div class="accordion-content">
                <p>This course is suitable for students, engineers, architects, interior designers, diploma holders, and mechanical engineering learners interested in CAD design and drafting.</p>
            </div>
        </div>
        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Is practical training included in the course?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, the program includes hands-on projects, real-world drafting exercises, and practical assignments to help students gain industry-focused experience.</p>
            </div>
        </div>
        <div class="accordion-item">
            <div class="accordion-header">
                <h5>What career opportunities are available after learning AutoCAD?</h5>
            </div>
            <div class="accordion-content">
                <p>After completing the course, students can explore opportunities in architecture, civil engineering, mechanical design, interior design, construction, and technical drafting industries.</p>
            </div>
        </div>
        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Does Netcoder provide certification and placement support?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, Netcoder Technology provides course certification, portfolio guidance, and placement assistance to help students prepare for professional opportunities in design and engineering fields.</p>
            </div>
        </div>
    </div>
    <!-- <PopUp Form  -->
    <div class="book-demo">
        <span class="close-btn" onclick="closeForm()">×</span>
        <h2><span>Book Your Demo class</span></h2>
        <form action="" onsubmit="return false;">
            <div class="main-inputs">
                <div>
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" placeholder="Your Number">
                </div>
                <!--  -->
                <div>
                    <label for="course">Select Course</label>
                    <select name="course" id="course" class="demo-courses" style="color: black;">
                    </select>
                </div>
                <!--  -->
                <div>
                    <label for="date">Select Date</label>
                    <input type="date" name="date" id="date">
                </div>
                <!--  -->
                <div>
                    <label for="number">Phone Number</label>
                    <input type="text" name="number" id="number" placeholder="77788-89999">
                </div>
                <!--  -->
                <div>
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" placeholder="your&#64;gmail.com">
                </div>
                <!--  -->
                <div>
                    <label for="address">Address</label>
                    <input type="text" name="address" id="address" placeholder="Your full address">
                </div>
                <!--  -->
            </div>
            <!--  -->
            <div class="book-demo-slot">
                <label for="slot">Select Slot</label>
                <div class="book-demo-slot-btn">
                    <button class="btn1" id="morningBtn" onclick="shiftSlot('Morning')">
                        <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M9.66047 13.5123C11.7878 13.5123 13.5123 11.7878 13.5123 9.66047C13.5123 7.53316 11.7878 5.80863 9.66047 5.80863C7.53315 5.80863 5.80862 7.53316 5.80862 9.66047C5.80862 11.7878 7.53315 13.5123 9.66047 13.5123Z"
                                stroke-width="1.2" stroke-miterlimit="10" />
                            <path d="M9.66043 1.3208V3.80876" stroke-width="1.2" stroke-miterlimit="10"
                                stroke-linecap="round" />
                            <path d="M9.66043 15.5122V18.0002" stroke-width="1.2" stroke-miterlimit="10"
                                stroke-linecap="round" />
                            <path d="M1.32108 9.66036H3.80885" stroke-width="1.2" stroke-miterlimit="10"
                                stroke-linecap="round" />
                            <path d="M15.512 9.66036H17.9998" stroke-width="1.2" stroke-miterlimit="10"
                                stroke-linecap="round" />
                            <path d="M3.76312 15.5573L5.52235 13.7983" stroke-width="1.2" stroke-miterlimit="10"
                                stroke-linecap="round" />
                            <path d="M13.7982 5.52266L15.5574 3.76346" stroke-width="1.2" stroke-miterlimit="10"
                                stroke-linecap="round" />
                            <path d="M15.5574 15.5573L13.7982 13.7983" stroke-width="1.2" stroke-miterlimit="10"
                                stroke-linecap="round" />
                            <path d="M5.52235 5.52266L3.76312 3.76346" stroke-width="1.2" stroke-miterlimit="10"
                                stroke-linecap="round" />
                        </svg>
                        <span> Morning</span>
                    </button>
                    <button class="btn2" id="eveningBtn" onclick="shiftSlot('Evening')">
                        <svg width="22" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18 8C18 4.13487 14.8661 1 11 1C7.13387 1 4 4.13343 4 7.99855" stroke-width="1.2"
                                stroke-miterlimit="10" />
                            <path d="M1 8H21" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" />
                            <path d="M4 10.5H18" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" />
                            <path d="M7.5 13H14.5" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" />
                        </svg>
                        <span> Evening</span>
                    </button>
                </div>
                <p id="slotWarning"
                    style="color: #ff5532; font-size: 13px; margin-top: 8px; display: none; text-align: center; font-weight: 600;">
                    Morning slot is not available after 12 PM for today.</p>
            </div>
            <!--  -->
            <p class="verify_war" id="verify_war"></p>

            <div class="book-demo-submit">
                <button class="color-btn" onclick="verify()">Sumbit Your Details</button>
            </div>
        </form>

    </div>
        <div class="background" id="otpModal">
        <div class="otp split-layout">
            <button class="close-btn" id="closeOtpBtn">&times;</button>
            <div class="otp-left">
                <img src="{{ asset('images/') }}/otp-illustration.png" alt="OTP Security Illustration">
            </div>
            <div class="otp-right">
                <form action onsubmit="return false;">
                    <h3>Verify Mobile Number</h3>
                    <div class="otpNumber">
                        <input type="number">
                        <input type="number" disabled>
                        <input type="number" disabled>
                        <input type="number" disabled>
                        <input type="number" disabled>
                        <input type="number" disabled>
                    </div>
                    <div class="error-msg">
                        <span class="error-msg-span"></span>
                    </div>
                    <p class="otpPara">Verify Captcha To Get OTP</p>
                    <div id="recaptcha-container"></div>
                    <button class="otp-btn-verify">Verify OTP & Book Demo</button>
                </form>
            </div>
        </div>
    </div>

    <!-- <PopUp Form Endded  -->
@endsection
