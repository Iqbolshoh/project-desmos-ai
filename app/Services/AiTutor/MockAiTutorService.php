<?php

namespace App\Services\AiTutor;

use App\Services\AiTutor\Contracts\AiTutorServiceInterface;
use App\Services\AiTutor\DTO\ChatRequestDTO;
use App\Services\AiTutor\DTO\SolveRequestDTO;
use App\Services\AiTutor\DTO\TutorResponseDTO;
use App\Services\AiTutor\DTO\TutorStepDTO;

class MockAiTutorService implements AiTutorServiceInterface
{
    public function solve(SolveRequestDTO $request): TutorResponseDTO
    {
        $query = mb_strtolower($request->query);

        if (str_contains($query, 'kvadrat tenglama')) {
            return new TutorResponseDTO(
                finalAnswer: 'x1 = 2, x2 = -2',
                explanation: 'Berilgan tenglamani yeçiş uçun kvadrat ildizdan foydalanamiz.',
                steps: [
                    new TutorStepDTO(1, 'Tenglamani yoziş', 'Tenglamani standart körinişda yozamiz:', 'x^2 - 4 = 0'),
                    new TutorStepDTO(2, 'Özgartiriş', '4 ni öng tomonga ötkazamiz.', 'x^2 = 4'),
                    new TutorStepDTO(3, 'Ildiz oliş', 'Ikkala tomondan kvadrat ildiz olamiz.', 'x = \pm 2'),
                ],
                graphExpression: 'y = x^2 - 4'
            );
        }

        if (str_contains($query, 'çiziq') || str_contains($query, 'chiziq')) {
            return new TutorResponseDTO(
                finalAnswer: 'y = 2x + 1',
                explanation: 'Bu töğri çiziq tenglamasi. U y öqini 1 da kesib ötadi va burçak koeffitsienti 2 ga teng.',
                steps: [
                    new TutorStepDTO(1, 'Tenglamani tahlil qiliş', 'Standart köriniş: y = mx + c', 'm=2, c=1'),
                ],
                graphExpression: 'y = 2x + 1'
            );
        }

        if (str_contains($query, 'aylana')) {
            return new TutorResponseDTO(
                finalAnswer: 'r = 5',
                explanation: 'Aylana markazi (0,0) nuqtada joylaşgan va radiusi 5 ga teng.',
                steps: [
                    new TutorStepDTO(1, 'Tenglamani tanib oliş', 'Standart aylana tenglamasi:', 'x^2 + y^2 = r^2'),
                    new TutorStepDTO(2, 'Radiusni topiş', 'r^2 = 25 bölsa, r = 5 böladi.', 'r = 5'),
                ],
                graphExpression: 'x^2 + y^2 = 25'
            );
        }

        // Default response
        return new TutorResponseDTO(
            finalAnswer: 'Noma\'lum',
            explanation: 'Sizning sörovingizni tuşuna olmadim. Iltimos, "kvadrat tenglama", "çiziq" yoki "aylana" haqida sörab köring.',
            steps: [],
            graphExpression: null
        );
    }

    public function chatReply(ChatRequestDTO $request): string
    {
        $message = mb_strtolower($request->message);

        if (str_contains($message, 'rahmat')) {
            return 'Arzimaydi! Yana qanday savollaringiz bor?';
        }

        if (str_contains($message, 'nega')) {
            return 'Çunki SAT imtihonida bunday masalalarni tez yeçiş usuli hisoblanadi. Formulani yodlab oling.';
        }

        return 'Tuşunmadim, qaytadan tuşuntirib bera olasizmi?';
    }
}
