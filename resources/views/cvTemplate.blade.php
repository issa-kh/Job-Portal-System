<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>CV - {{ $cv['personal_info']['name'] }}</title>
    <style>
        /* ====================================
           Optimized for DomPDF — Single Page
           ==================================== */
        @page {
            size: A4;
            margin: 10mm;
        }

        html, body {
            height: 100%;
            overflow: hidden;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11pt;
            line-height: 1.6;
            color: #333;
            margin: 10mm;
        }

        .container {
            width: 100%;
            transform: scale(0.95); /* Reduce content to fit in one page */
            transform-origin: top left;
        }

        /* Header */
        .header {
            background-color: #667eea;
            color: white;
            padding: 15px;
            margin-bottom: 15px;
        }

        .header h1 {
            font-size: 22pt;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .contact-info {
            font-size: 10pt;
            margin-top: 10px;
            line-height: 1.6;
        }

        .contact-info div {
            margin-bottom: 2px;
        }

        /* Sections */
        .section {
            margin-bottom: 12px;
        }

        .section-title {
            font-size: 13pt;
            color: #667eea;
            border-bottom: 1.5px solid #667eea;
            padding-bottom: 3px;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .summary {
            font-size: 10.5pt;
            text-align: justify;
            line-height: 1.5;
            margin-bottom: 8px;
        }

        /* Experience */
        .experience-item {
            margin-bottom: 10px;
        }

        .job-title {
            font-weight: bold;
            font-size: 11.5pt;
            color: #333;
        }

        .company-duration {
            color: #666;
            font-size: 10pt;
            font-style: italic;
        }

        .description {
            font-size: 10pt;
            text-align: justify;
        }

        .achievements {
            margin-top: 4px;
            padding-left: 18px;
        }

        .achievements li {
            font-size: 9.5pt;
            margin-bottom: 2px;
        }

        /* Skills */
        .skills-table {
            width: 100%;
        }

        .skills-table td {
            width: 50%;
            vertical-align: top;
        }

        .skill-category h4 {
            color: #667eea;
            margin-bottom: 4px;
            font-size: 10.5pt;
        }

        .skill-tag {
            display: inline-block;
            background-color: #f0f0f0;
            padding: 2px 8px;
            margin: 1px 2px 1px 0;
            border-radius: 8px;
            font-size: 9pt;
            color: #555;
        }

        .education-item,
        .certifications li,
        .languages li {
            font-size: 10pt;
            margin-bottom: 4px;
        }
    </style>
</head>
<body>
    <div class="container">

        <!-- Header -->
        <div class="header">
            <h1>{{ $cv['personal_info']['name'] }}</h1>
            <div class="contact-info">
                <div>Email: {{ $cv['personal_info']['email'] }}</div>
                @if(!empty($cv['personal_info']['phone']))
                    <div>Phone: {{ $cv['personal_info']['phone'] }}</div>
                @endif
                @if(!empty($cv['personal_info']['address']))
                    <div>Location: {{ $cv['personal_info']['address'] }}</div>
                @endif
                @if(!empty($cv['personal_info']['linkedin']))
                    <div>LinkedIn: {{ $cv['personal_info']['linkedin'] }}</div>
                @endif
                @if(!empty($cv['personal_info']['github']))
                    <div>GitHub: {{ $cv['personal_info']['github'] }}</div>
                @endif
            </div>
        </div>

        <!-- Summary -->
        @if(!empty($cv['summary']))
        <div class="section">
            <h2 class="section-title">Professional Summary</h2>
            <p class="summary">{{ $cv['summary'] }}</p>
        </div>
        @endif

        <!-- Experience -->
        @if(!empty($cv['experience']))
        <div class="section">
            <h2 class="section-title">Work Experience</h2>
            @foreach($cv['experience'] as $exp)
            <div class="experience-item">
                <div class="job-title">{{ $exp['title'] }}</div>
                <div class="company-duration">
                    {{ $exp['company'] }} 
                    @if(!empty($exp['duration'])) | {{ $exp['duration'] }} @endif
                </div>
                @if(!empty($exp['description']))
                <p class="description">{{ $exp['description'] }}</p>
                @endif
                @if(!empty($exp['achievements']))
                <ul class="achievements">
                    @foreach($exp['achievements'] as $ach)
                    <li>{{ $ach }}</li>
                    @endforeach
                </ul>
                @endif
            </div>
            @endforeach
        </div>
        @endif

        <!-- Skills -->
        @if(!empty($cv['skills']))
        <div class="section">
            <h2 class="section-title">Skills</h2>
            <table class="skills-table">
                <tr>
                    @if(!empty($cv['skills']['technical']))
                    <td>
                        <div class="skill-category">
                            <h4>Technical Skills</h4>
                            @foreach($cv['skills']['technical'] as $skill)
                            <span class="skill-tag">{{ $skill }}</span>
                            @endforeach
                        </div>
                    </td>
                    @endif
                    @if(!empty($cv['skills']['soft']))
                    <td>
                        <div class="skill-category">
                            <h4>Soft Skills</h4>
                            @foreach($cv['skills']['soft'] as $skill)
                            <span class="skill-tag">{{ $skill }}</span>
                            @endforeach
                        </div>
                    </td>
                    @endif
                </tr>
            </table>

            @if(!empty($cv['skills']['tools']))
            <div class="skill-category">
                <h4>Tools & Technologies</h4>
                @foreach($cv['skills']['tools'] as $tool)
                <span class="skill-tag">{{ $tool }}</span>
                @endforeach
            </div>
            @endif
        </div>
        @endif

        <!-- Education -->
        @if(!empty($cv['personal_info']['education']))
        <div class="section">
            <h2 class="section-title">Education</h2>
            <div class="education-item">{{ $cv['personal_info']['education'] }}</div>
        </div>
        @endif

        <!-- Certifications -->
        @if(!empty($cv['certifications']))
        <div class="section">
            <h2 class="section-title">Certifications</h2>
            <ul>
                @foreach($cv['certifications'] as $cert)
                <li>{{ $cert }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Languages -->
        @if(!empty($cv['languages']))
        <div class="section">
            <h2 class="section-title">Languages</h2>
            <ul>
                @foreach($cv['languages'] as $lang)
                <li>{{ $lang['name'] }} - {{ $lang['level'] }}</li>
                @endforeach
            </ul>
        </div>
        @endif

    </div>
</body>
</html>
