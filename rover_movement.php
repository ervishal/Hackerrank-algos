<?php
/*
 * Problem Statement: Bounded Mars Rover Matrix Movement
 *
 * A rover starts at the top-left origin (row = 0, column = 0) of a square
 * matrix of size matrixSize x matrixSize. Cells use 0-based row-major numbering:
 *
 *     position = row * matrixSize + column
 *
 * The rover executes a sequence of commands: RIGHT, UP, LEFT, and DOWN.
 * The rover cannot move outside the matrix boundaries (0 <= row < matrixSize
 * and 0 <= column < matrixSize). Any command that would push the rover out of
 * bounds must be ignored, leaving the rover in its current cell:
 *
 *     RIGHT : column = column + 1  (only if column < matrixSize - 1)
 *     UP    : row = row - 1        (only if row > 0)
 *     LEFT  : column = column - 1  (only if column > 0)
 *     DOWN  : row = row + 1        (only if row < matrixSize - 1)
 *
 * Example Grid (4 x 4 Matrix):
 *
 *               col 0   col 1   col 2   col 3
 *             +-------+-------+-------+-------+
 *     row  0  |   0   |   1   |   2   |   3   |
 *             +-------+-------+-------+-------+
 *     row  1  |   4   |   5   |   6   |   7   |
 *             +-------+-------+-------+-------+
 *     row  2  |   8   |   9   |  10   |  11   |
 *             +-------+-------+-------+-------+
 *     row  3  |  12   |  13   |  14   |  15   |
 *             +-------+-------+-------+-------+
 *
 * Input Format:
 *   - First line: integer matrixSize (matrixSize >= 1)
 *   - Remaining lines: one command per line (RIGHT, UP, LEFT, or DOWN) until EOF
 *
 * Output Format:
 *   - Single integer: row * matrixSize + column
 *
 * Sample Input:
 *   4
 *   RIGHT
 *   UP
 *   LEFT
 *   DOWN
 *
 * Sample Output:
 *   4
 *
 * Trace:
 *   Start : (0, 0) -> 0 * 4 + 0 = 0
 *   RIGHT : (0, 1) -> 0 * 4 + 1 = 1
 *   UP    : (0, 1) -> ignored (row is already 0)
 *   LEFT  : (0, 0) -> 0 * 4 + 0 = 0
 *   DOWN  : (1, 0) -> 1 * 4 + 0 = 4
 */

function moveRover(int $matrixSize, array $cmds): int
{
    if ($matrixSize < 1) {
        throw new InvalidArgumentException('Matrix size must be at least 1.');
    }

    $curRow = $curCol = 0;
    $moves = [
        'RIGHT' => [0, 1],
        'UP' => [-1, 0],
        'DOWN' => [1, 0],
        'LEFT' => [0, -1],
    ];

    foreach ($cmds as $command) {
        $command = strtoupper(trim($command));
        if (!isset($moves[$command])) {
            continue;
        }

        $newRow = $curRow + $moves[$command][0];
        $newCol = $curCol + $moves[$command][1];
        if ($newRow >= 0 && $newRow < $matrixSize && $newCol >= 0 && $newCol < $matrixSize) {
            $curRow = $newRow;
            $curCol = $newCol;
        }
    }

    return $curRow * $matrixSize + $curCol;
}


function runTests(): void
{
    $cases = [
        'sample_trace_4x4' => [
            'matrixSize' => 4,
            'cmds' => ['RIGHT', 'UP', 'LEFT', 'DOWN'],
            'expected' => 4, // (0,0) -> (0,1) -> ignored -> (0,0) -> (1,0)
        ],
        'empty_commands' => [
            'matrixSize' => 4,
            'cmds' => [],
            'expected' => 0,
        ],
        'single_cell_1x1' => [
            'matrixSize' => 1,
            'cmds' => ['RIGHT', 'DOWN', 'LEFT', 'UP'],
            'expected' => 0, // Every move hits a wall
        ],
        'clamp_top_left_corner' => [
            'matrixSize' => 3,
            'cmds' => ['UP', 'UP', 'LEFT', 'LEFT'],
            'expected' => 0,
        ],
        'clamp_bottom_right_corner' => [
            'matrixSize' => 3,
            'cmds' => ['RIGHT', 'RIGHT', 'RIGHT', 'DOWN', 'DOWN', 'DOWN'],
            'expected' => 8, // (2, 2) -> 2 * 3 + 2 = 8
        ],
        'walk_full_perimeter_4x4' => [
            'matrixSize' => 4,
            'cmds' => [
                'RIGHT', 'RIGHT', 'RIGHT',
                'DOWN', 'DOWN', 'DOWN',
                'LEFT', 'LEFT', 'LEFT',
                'UP', 'UP', 'UP',
            ],
            'expected' => 0,
        ],
        'whitespace_and_lowercase' => [
            'matrixSize' => 4,
            'cmds' => [' right ', 'down', ' RIGHT '],
            'expected' => 6, // (1, 2) -> 1 * 4 + 2 = 6
        ],
        'unknown_command_ignored' => [
            'matrixSize' => 4,
            'cmds' => ['RIGHT', 'DIAGONAL', 'DOWN'],
            'expected' => 5, // (1, 1) -> 1 * 4 + 1 = 5
        ],
    ];

    foreach ($cases as $name => $case) {
        $actual = moveRover($case['matrixSize'], $case['cmds']);
        if ($actual !== $case['expected']) {
            throw new RuntimeException(
                "FAIL [{$name}]: expected {$case['expected']}, got {$actual}"
            );
        }
        echo "PASS [{$name}] => {$actual}" . PHP_EOL;
    }
}

runTests();
