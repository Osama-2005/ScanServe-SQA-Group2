<?php
/*
 * BillCalculator.php
 * Calculates the bill of an order: subtotal, service charge, total, and the share of each
 * person when the group splits the bill equally (Smart Group Bill). Risk R-03: wrong bill.
 * Pure logic: no database and no session, so it can be unit tested.
 * All amounts are in JOD with 2 decimals.
 */
class BillCalculator
{
    // Service charge added to every bill, in percent
    public const SERVICE_PERCENT = 10;

    // Sum of quantity x unit price of every line: [['quantity' => 2, 'unit_price' => '1.50'], ...]
    public static function subtotal(array $lines): float
    {
        $subtotal = 0.0;
        foreach ($lines as $line) {
            $subtotal += (int) $line['quantity'] * (float) $line['unit_price'];
        }
        return round($subtotal, 2);
    }

    public static function serviceCharge(float $subtotal): float
    {
        return round($subtotal * self::SERVICE_PERCENT / 100, 2);
    }

    public static function total(array $lines): float
    {
        $subtotal = self::subtotal($lines);
        return round($subtotal + self::serviceCharge($subtotal), 2);
    }

    // Splits the total between $people. The shares are rounded to 2 decimals and the first
    // person pays the few fils left over, so the shares always add up to the exact total.
    public static function splitEqually(float $total, int $people): array
    {
        if ($people <= 0) {
            throw new InvalidArgumentException('The number of people must be at least 1.');
        }

        $totalFils = (int) round($total * 1000);
        $shareFils = intdiv($totalFils, $people);
        $leftOver = $totalFils - $shareFils * $people;

        $shares = array_fill(0, $people, round($shareFils / 1000, 3));
        $shares[0] = round(($shareFils + $leftOver) / 1000, 3);

        return $shares;
    }

    // Smart Group Bill (US-05): each line is assigned to the person who ordered it, and each
    // person pays their lines plus the service charge on them. Ported from Ubay's Phase 2
    // splitBillByItems() (EasyOrder-Pay, JavaScript) into the group's PHP service.
    // $assignments[i] is the person who pays $lines[i]; $people lists everybody at the table.
    // Returns ['Ali' => 3.85, 'Sara' => 6.05, ...] with 2 decimals.
    public static function splitByItems(array $lines, array $assignments, array $people): array
    {
        if ($people === []) {
            throw new InvalidArgumentException('Choose at least one person.');
        }
        if (count($assignments) !== count($lines)) {
            throw new InvalidArgumentException('Every line must be assigned to a person.');
        }

        $subtotals = array_fill_keys($people, 0.0);
        foreach (array_values($lines) as $index => $line) {
            $person = $assignments[$index];
            if (!array_key_exists($person, $subtotals)) {
                throw new InvalidArgumentException("$person is not at this table.");
            }
            $subtotals[$person] += (int) $line['quantity'] * (float) $line['unit_price'];
        }

        $shares = [];
        foreach ($subtotals as $person => $subtotal) {
            $subtotal = round($subtotal, 2);
            $shares[$person] = round($subtotal + self::serviceCharge($subtotal), 2);
        }
        return $shares;
    }
}
