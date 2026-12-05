<?php

namespace App\Services\Typing;

use App\Models\TypingResult;

class TypingTestService
{
    public function getPassages(string $language): array
    {
        if ($language === 'hi') {
            return [
                'भारत एक विविधतापूर्ण और सांस्कृतिक रूप से समृद्ध देश है जहाँ अनेक भाषाएँ और परंपराएँ साथ-साथ फलती-फूलती हैं। तकनीक और डिजिटल शिक्षा ने आज के युवाओं को नए अवसर प्रदान किए हैं।',
                'नियमित अभ्यास और सही एकाग्रता से किसी भी कौशल में दक्षता प्राप्त की जा सकती है। हिंदी टाइपिंग में गति और शुद्धता दोनों का संतुलन अत्यंत आवश्यक होता है।',
                'सुबह की ताजी हवा और शांत वातावरण मन को नई ऊर्जा से भर देते हैं। समय का सदुपयोग करने वाले व्यक्ति जीवन के हर क्षेत्र में सफलता प्राप्त करते हैं।',
            ];
        }

        return [
            'Precision in software engineering comes from clarity of thought, disciplined habits, and relentless attention to edge cases. Clean architecture outlives trends and scales gracefully under real-world traffic.',
            'Typography and spacing define how users perceive trust before they read a single paragraph. Good tools disappear into the workflow, letting makers focus entirely on the craft at hand.',
            'Search engines reward websites that load quickly, structure headings semantically, provide descriptive alt attributes, and respect user privacy without bloated tracking scripts.',
        ];
    }

    public function recordResult(?int $userId, array $data): TypingResult
    {
        return TypingResult::create([
            'user_id' => $userId,
            'guest_name' => $userId ? null : ($data['guest_name'] ?? 'Guest'),
            'language' => $data['language'],
            'mode' => $data['mode'],
            'wpm' => $data['wpm'],
            'raw_wpm' => $data['raw_wpm'],
            'accuracy' => $data['accuracy'],
            'duration_sec' => $data['duration_sec'],
            'errors_count' => $data['errors_count'],
            'created_at' => now(),
        ]);
    }

    public function getLeaderboard(string $language, int $limit = 10)
    {
        return TypingResult::with('user:id,name')
            ->where('language', $language)
            ->orderByDesc('wpm')
            ->orderByDesc('accuracy')
            ->limit($limit)
            ->get();
    }
}
