<?php

require_once __DIR__ . '/storage.php';

function loadReviews(): array
{
    $data = readJsonFile('reviews.json', ['reviews' => []]);

    return $data['reviews'] ?? [];
}

function reviewsOfProduct(int $pid): array
{
    $reviews = loadReviews();
    $results = [];

    foreach ($reviews as $review) {

        if ((int)$review['pid'] === $pid) {
            $results[] = $review;
        }
    }

    return $results;
}

function averageRating(int $pid): float
{
    $reviews = reviewsOfProduct($pid);

    if (empty($reviews)) {
        return 0.0;
    }

    $total = 0;

    foreach ($reviews as $review) {
        $total += $review['rating'];
    }

    return round($total / count($reviews), 1);
}

function saveReview(
    int $pid,
    string $username,
    int $rating,
    string $comment
): bool
{
    $comment = trim($comment);

    if ($rating < 1 || $rating > 5) {
        return false;
    }

    if ($comment === '' || strlen($comment) > 1000) {
        return false;
    }

    $result = modifyJsonFile(
        'reviews.json',

        function (array $data) use (
            $pid, $username, $rating, $comment
        ): array {

            $data['reviews'] = $data['reviews'] ?? [];

            foreach ($data['reviews'] as $index => $review) {

                if ((int)$review['pid'] === $pid &&
                    $review['user'] === $username) {

                    $data['reviews'][$index]['rating'] = $rating;
                    $data['reviews'][$index]['comment'] = $comment;
                    $data['reviews'][$index]['updated'] = date('c');

                    return $data;
                }
            }

            $data['reviews'][] = [
                'pid' => $pid,
                'user' => $username,
                'rating' => $rating,
                'comment' => $comment,
                'created' => date('c')
            ];

            return $data;
        },

        ['reviews' => []]
    );

    return $result !== null;
}