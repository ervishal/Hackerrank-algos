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
