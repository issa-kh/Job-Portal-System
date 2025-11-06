<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class AiService
{
    protected string $apiKey;
    protected string $model;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key', env('GEMINI_API_KEY'));
        $this->model = config('services.gemini.model', env('GEMINI_MODEL', 'gemini-2.5-flash'));
        $this->baseUrl = config('services.gemini.api_url', 'https://generativelanguage.googleapis.com/v1beta');
    }

    /**
     * Generate complete CV content using Gemini AI
     * 
     * @param User $user
     * @param array $additionalInfo
     * @return array
     * @throws \Exception
     */
    public function generateCvContent(User $user): array
    {
        try {
            $prompt = $this->buildCvPrompt($user);
            //return $prompt;
            
            Log::info('Generating CV with Gemini', [
                'user_id' => $user->id,
                'model' => $this->model
            ]);

            $response = $this->callGeminiApi($prompt, [
                'temperature' => 0.7,
                'maxOutputTokens' => 4096,
            ]);
            
            

            if (!$response['success']) {
                throw new \Exception($response['error'] ?? 'Gemini API request failed');
            }
            

            $content = $response['text'];
            
            // Clean and parse JSON response
            $cvData = $this->parseJsonResponse($content);
            
            if (!$cvData) {
                Log::error('Failed to parse Gemini CV response', [
                    'user_id' => $user->id,
                    'raw_response' => $content
                ]);
                throw new \Exception('Failed to parse AI response');
            }

            // Structure and validate data
            return $this->structureCvData($cvData, $user);
            
        } catch (\Exception $e) {
            Log::error('CV AI Generation Error', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Generate professional summary only
     * 
     * @param User $user
     * @return string
     */
    public function generateProfessionalSummary(User $user): string
    {
        try {
            $skills = is_array($user->skills) 
                ? implode(', ', $user->skills) 
                : ($user->skills ?? 'various technologies');
            
            $prompt = "Generate a compelling professional summary for a CV (2-3 sentences only).

**Profile:**
- Name: {$user->name}
- Education: {$user->education}
- Key Skills: {$skills}

**Requirements:**
- Write in third person
- Be achievement-oriented
- Highlight potential and strengths
- Keep it concise (2-3 sentences)
- Return ONLY the summary text, no formatting or extra text

Generate the professional summary now:";

            $response = $this->callGeminiApi($prompt, [
                'temperature' => 0.8,
                'maxOutputTokens' => 250,
            ]);

            if ($response['success']) {
                return trim($response['text']);
            }

            // Fallback summary
            return "Motivated professional with expertise in {$skills}, seeking to leverage technical skills and educational background to contribute to innovative projects.";
            
        } catch (\Exception $e) {
            Log::error('Professional summary generation error: ' . $e->getMessage());
            return "Dedicated professional with a strong background in technology and a passion for continuous learning.";
        }
    }

    /**
     * Enhance job description to be more professional and achievement-focused
     * 
     * @param string $jobTitle
     * @param string $basicDescription
     * @param string|null $company
     * @return string
     */
    public function enhanceJobDescription(string $jobTitle, string $basicDescription, ?string $company = null): string
    {
        try {
            $companyText = $company ? "Company: {$company}\n" : "";
            
            $prompt = "You are a professional CV writer. Enhance this job description to be more impactful.

**Job Information:**
Job Title: {$jobTitle}
{$companyText}Basic Description: {$basicDescription}

**Instructions:**
- Rewrite as a professional, achievement-focused description
- Use action verbs (Led, Developed, Implemented, Architected, etc.)
- Include quantifiable achievements if possible
- Keep it 2-3 sentences
- Focus on impact and results
- Return ONLY the enhanced description, no extra formatting

Enhanced description:";

            $response = $this->callGeminiApi($prompt, [
                'temperature' => 0.7,
                'maxOutputTokens' => 300,
            ]);

            if ($response['success']) {
                return trim($response['text']);
            }

            return $basicDescription;
            
        } catch (\Exception $e) {
            Log::error('Job description enhancement error: ' . $e->getMessage());
            return $basicDescription;
        }
    }

    /**
     * Generate achievements list for a job position
     * 
     * @param string $jobTitle
     * @param string $description
     * @return array
     */
    public function generateAchievements(string $jobTitle, string $description): array
    {
        try {
            $prompt = "Generate 3-5 specific, quantifiable achievements for this position:

Job Title: {$jobTitle}
Description: {$description}

Return ONLY a JSON array of achievement strings. Each achievement should:
- Start with an action verb
- Include metrics or quantifiable results when possible
- Be specific and impactful

Example format:
[\"Increased system performance by 40% through optimization\", \"Led team of 5 developers\"]

Generate the achievements array now:";

            $response = $this->callGeminiApi($prompt, [
                'temperature' => 0.7,
                'maxOutputTokens' => 400,
            ]);

            if ($response['success']) {
                $achievements = $this->parseJsonResponse($response['text']);
                if (is_array($achievements)) {
                    return $achievements;
                }
            }

            return [
                "Delivered high-quality results consistently",
                "Collaborated effectively with team members",
                "Contributed to project success"
            ];
            
        } catch (\Exception $e) {
            Log::error('Achievement generation error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Suggest relevant skills based on user profile
     * 
     * @param User $user
     * @param array $additionalInfo
     * @return array
     */
    public function suggestSkills(User $user): array
    {
        try {
            $currentSkills = is_array($user->skills) 
                ? implode(', ', $user->skills) 
                : ($user->skills ?? '');

            $prompt = "Based on this profile, suggest 10-15 relevant skills they should add to their CV:

**Current Skills:** {$currentSkills}
**Education:** {$user->education}


Return ONLY a JSON object with this structure:
{
    \"technical\": [\"Skill1\", \"Skill2\"],
    \"soft\": [\"Skill1\", \"Skill2\"],
    \"tools\": [\"Tool1\", \"Tool2\"]
}

Generate the skills now:";

            $response = $this->callGeminiApi($prompt, [
                'temperature' => 0.6,
                'maxOutputTokens' => 500,
            ]);

            if ($response['success']) {
                $skills = $this->parseJsonResponse($response['text']);
                if (is_array($skills)) {
                    return $skills;
                }
            }

            return [
                'technical' => [],
                'soft' => ['Communication', 'Problem Solving', 'Teamwork'],
                'tools' => []
            ];
            
        } catch (\Exception $e) {
            Log::error('Skill suggestion error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Suggest relevant certifications
     * 
     * @param User $user
     * @return array
     */
    public function suggestCertifications(User $user): array
    {
        try {
            $skills = is_array($user->skills) 
                ? implode(', ', $user->skills) 
                : ($user->skills ?? '');

            $prompt = "Suggest 5 relevant professional certifications for this profile:

**Education:** {$user->education}
**Skills:** {$skills}

Return ONLY a JSON array of certification names that would boost their career.
Example: [\"AWS Certified Developer\", \"Google Cloud Associate\"]

Generate the certifications array now:";

            $response = $this->callGeminiApi($prompt, [
                'temperature' => 0.5,
                'maxOutputTokens' => 300,
            ]);

            if ($response['success']) {
                $certs = $this->parseJsonResponse($response['text']);
                if (is_array($certs)) {
                    return $certs;
                }
            }

            return [
                'Professional Certification in relevant field',
                'Industry-specific training',
                'Technical skills certification'
            ];
            
        } catch (\Exception $e) {
            Log::error('Certification suggestion error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Test Gemini API connection
     * 
     * @return array
     */
    public function testConnection(): array
    {
        try {
            $response = $this->callGeminiApi(
                'Say "Gemini API is working perfectly!" in a friendly way.',
                ['temperature' => 1.0, 'maxOutputTokens' => 100]
            );

            if ($response['success']) {
                return [
                    'status' => 'success',
                    'message' => 'Gemini API is connected successfully',
                    'response' => $response['text'],
                    'model' => $this->model
                ];
            }

            return [
                'status' => 'error',
                'message' => 'Gemini API connection failed',
                'error' => $response['error'] ?? 'Unknown error'
            ];
            
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Call Gemini API
     * 
     * @param string $prompt
     * @param array $config
     * @return array ['success' => bool, 'text' => string, 'error' => string]
     */
    protected function callGeminiApi(string $prompt, array $config = []): array
    {
        try {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent";

            $payload = [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => $config['temperature'] ?? 0.7,
                    'topK' => $config['topK'] ?? 40,
                    'topP' => $config['topP'] ?? 0.95,
                    'maxOutputTokens' => $config['maxOutputTokens'] ?? 1024,
                ],
                'safetySettings' => [
                    [
                        'category' => 'HARM_CATEGORY_HARASSMENT',
                        'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                    ],
                    [
                        'category' => 'HARM_CATEGORY_HATE_SPEECH',
                        'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                    ],
                    [
                        'category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT',
                        'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                    ],
                    [
                        'category' => 'HARM_CATEGORY_DANGEROUS_CONTENT',
                        'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                    ]
                ]
            ];
            

            $response = Http::timeout(60)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'x-goog-api-key' => "{$this->apiKey}",
                    'accept' => 'application/json'

                ])
                ->post($url, $payload);

            if (!$response->successful()) {
                Log::error('Gemini API Error', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                return [
                    'success' => false,
                    'error' => 'API request failed: ' . $response->status()
                ];
            }

            $data = $response->json();
            
            
            // Extract text from response
            $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
            
            if (!$text) {
                return [
                    'success' => false,
                    'error' => 'No content in response'
                ];
            }

            return [
                'success' => true,
                'text' => $text,
                'raw_data' => $data
            ];
            
        } catch (\Exception $e) {
            Log::error('Gemini API Exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Build comprehensive CV generation prompt
     * 
     * @param User $user
     * @param array $additionalInfo
     * @return string
     */
    public function buildCvPrompt(User $user): string
{
    // معالجة المهارات
    $skills = is_array($user->skills)
        ? implode(', ', $user->skills)
        : ($user->skills ?? 'N/A');

    // معالجة الخبرات
    $experiences = [];
    if (is_string($user['experiences']) && $user['experiences'] !== '') {
        $decoded = json_decode($user['experiences'], true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            $experiences = $decoded;
        }
    }

    $experienceText = '';
    if (!empty($experiences)) {
        $experienceText = "\nWork Experience:\n";
        foreach ($experiences as $exp) {
            $experienceText .= "- {$exp['title']} at {$exp['company']} ({$exp['duration']}): {$exp['description']}\n";
        }
    }

    // معالجة اللغات
    $languages = [];
    if (is_string($user['languages']) && $user['languages'] !== '') {
        $decodedLanguages = json_decode($user['languages'], true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decodedLanguages)) {
            $languages = $decodedLanguages;
        }
    }

    // بناء الـ Prompt النهائي المختصر
    return "
You are a professional CV writer. Create a complete, structured, ATS-friendly CV in valid JSON only.

**CANDIDATE INFO**
Name: {$user->name}
Email: {$user->email}
Phone: {$user->phone}
Education: {$user->education}
Skills: {$skills}
Languages: " . json_encode($languages) . "
{$experienceText}

**INSTRUCTIONS**
- Write a concise professional summary (3–4 lines).
- Expand each job with strong action verbs and quantifiable achievements (STAR format).
- Organize skills into technical, soft, and tools (8–12 per group).
- Suggest 3–5 relevant certifications.
- Include realistic languages and proficiency.

**RESPONSE FORMAT**
Return ONLY JSON using this structure:
{
  \"summary\": \"...\", 
  \"experience\": [
    {\"title\": \"...\", \"company\": \"...\", \"duration\": \"...\", \"description\": \"...\", \"achievements\": [\"...\", \"...\"]}
  ],
  \"skills\": {
    \"technical\": [\"...\"],
    \"soft\": [\"...\"],
    \"tools\": [\"...\"]
  },
  \"certifications\": [\"...\"],
  \"languages\": [
    {\"name\": \"English\", \"level\": \"Professional\"},
    {\"name\": \"Arabic\", \"level\": \"Native\"}
  ]
}
Generate now.";
}


    /**
     * Parse and clean JSON response from Gemini
     * 
     * @param string $content
     * @return array|null
     */
    protected function parseJsonResponse(string $content): ?array
    {
        // Remove markdown code blocks
        $content = preg_replace('/```json\s*/i', '', $content);
        $content = preg_replace('/```\s*$/i', '', $content);
        $content = trim($content);
        
        // Try to extract JSON object if surrounded by text
        if (preg_match('/\{.*\}/s', $content, $matches)) {
            $content = $matches[0];
        }
        
        // Try to decode
        $data = json_decode($content, true);
        
        if (json_last_error() === JSON_ERROR_NONE) {
            return $data;
        }
        
        Log::warning('JSON parse error', [
            'error' => json_last_error_msg(),
            'content_preview' => substr($content, 0, 200)
        ]);
        
        return null;
    }

    /**
     * Structure and validate CV data
     * 
     * @param array $aiData
     * @param User $user
     * @return array
     */
    protected function structureCvData(array $aiData, User $user): array
    {
        return [
            'personal_info' => [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'education' => $user->education,
            ],
            'summary' => $aiData['summary'] ?? 
                'Motivated professional with a strong background in technology and a passion for innovation and continuous learning.',
            'experience' => $aiData['experience'] ?? [],
            'skills' => $aiData['skills'] ?? [
                'technical' => is_array($user->skills) ? $user->skills : [],
                'soft' => ['Communication', 'Problem Solving', 'Teamwork'],
                'tools' => []
            ],
            'certifications' => $aiData['certifications'] ?? [],
            'languages' => $aiData['languages'] ?? [
                ['name' => 'English', 'level' => 'Professional']
            ],
            'generated_at' => now()->toDateTimeString(),
        ];
    }

    /**
     * Get API usage stats (cached)
     * 
     * @return array
     */
    public function getUsageStats(): array
    {
        $cacheKey = 'gemini_usage_' . date('Y-m-d');
        
        return Cache::remember($cacheKey, 3600, function () {
            return [
                'requests_today' => 0,
                'tokens_used_today' => 0,
                'last_request' => null,
            ];
        });
    }

    /**
     * Increment usage counter
     * 
     * @param int $tokens
     */
    protected function incrementUsage(int $tokens = 0): void
    {
        $cacheKey = 'gemini_usage_' . date('Y-m-d');
        
        $stats = Cache::get($cacheKey, [
            'requests_today' => 0,
            'tokens_used_today' => 0,
        ]);
        
        $stats['requests_today']++;
        $stats['tokens_used_today'] += $tokens;
        $stats['last_request'] = now()->toDateTimeString();
        
        Cache::put($cacheKey, $stats, 86400); // 24 hours
    }
}