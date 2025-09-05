<?php
declare(strict_types=1);

namespace App\Controller;

use DateTime;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CalendarController extends AbstractController
{
    #[Route('/', name: 'calendar_default', methods: ['GET'])]
    #[Route('/calendar', name: 'calendar', methods: ['GET'])]
    public function default(Request $request): Response
    {
        $path = $request->query->get('path', 'calendar_table_year_month');
        $currentDate = new DateTime();
        $year = (int)$currentDate->format('Y');
        $month = (int)$currentDate->format('m');

        return $this->redirectToRoute((string)$path, [
            'year' => $year,
            'month' => $month
        ]);
    }

    #[Route('/calendar/weekends/{month}', name: 'calendar_weekends_month', methods: ['GET'])]
    #[Route('/calendar/weekends/{year}/{month}', name: 'calendar_weekends_year_month', methods: ['GET'])]
    public function weekends(?int $year = null, ?int $month = null): Response
    {
        $currentDate = new DateTime();
        $year = $year ?? (int)$currentDate->format('Y');
        $month = $month ?? (int)$currentDate->format('m');

        $calendarData = $this->generateCalendarData($year, $month);

        return $this->render('calendar/weekend.html.twig', [
            'year' => $year,
            'month' => $month,
            'month_name' => $calendarData['month_name'],
            'weeks' => $calendarData['weeks'],
            'type' => 'Выходные',
            'current_date' => $currentDate,
            'self_path' => 'calendar_weekends_year_month',
            'prev_month' => $this->getPrevMonth($year, $month),
            'next_month' => $this->getNextMonth($year, $month),
        ]);
    }

    #[Route('/calendar/list/{month}', name: 'calendar_list_month', methods: ['GET'])]
    #[Route('/calendar/list/{year}/{month}', name: 'calendar_list_year_month', methods: ['GET'])]
    public function list(?int $year = null, ?int $month = null): Response
    {
        $currentDate = new DateTime();
        $year = $year ?? (int)$currentDate->format('Y');
        $month = $month ?? (int)$currentDate->format('m');

        $calendarData = $this->generateCalendarData($year, $month);

        return $this->render('calendar/list.html.twig', [
            'year' => $year,
            'month' => $month,
            'month_name' => $calendarData['month_name'],
            'weeks' => $calendarData['weeks'],
            'type' => 'Список',
            'current_date' => $currentDate,
            'self_path' => 'calendar_list_year_month',
            'prev_month' => $this->getPrevMonth($year, $month),
            'next_month' => $this->getNextMonth($year, $month),
        ]);
    }

    #[Route('/calendar/table/{month}', name: 'calendar_table_month', methods: ['GET'])]
    #[Route('/calendar/table/{year}/{month}', name: 'calendar_table_year_month', methods: ['GET'])]
    public function table(?int $year = null, ?int $month = null): Response
    {
        $currentDate = new DateTime();
        $year = $year ?? (int)$currentDate->format('Y');
        $month = $month ?? (int)$currentDate->format('m');

        $calendarData = $this->generateCalendarData($year, $month);

        return $this->render('calendar/table.html.twig', [
            'year' => $year,
            'month' => $month,
            'month_name' => $calendarData['month_name'],
            'weeks' => $calendarData['weeks'],
            'type' => 'Таблица',
            'current_date' => $currentDate,
            'self_path' => 'calendar_table_year_month',
            'prev_month' => $this->getPrevMonth($year, $month),
            'next_month' => $this->getNextMonth($year, $month),
        ]);
    }

    private function generateCalendarData(int $year, int $month): array
    {
        $date = new DateTime("$year-$month-01");

        $monthName = $date->format('F');
        $daysInMonth = (int)$date->format('t');
        $firstDayOfWeek = (int)$date->format('N');

        $weeks = [];
        $currentDay = 1;

        $week = [];

        for ($i = 1; $i < $firstDayOfWeek; $i++) {
            $week[] = null;
        }

        while (count($week) < 7 && $currentDay <= $daysInMonth) {
            $week[] = $currentDay++;
        }
        $weeks[] = $week;

        while ($currentDay <= $daysInMonth) {
            $week = [];
            for ($i = 0; $i < 7 && $currentDay <= $daysInMonth; $i++) {
                $week[] = $currentDay++;
            }
            $weeks[] = $week;
        }

        return [
            'month_name' => $monthName,
            'weeks' => $weeks
        ];
    }

    private function getPrevMonth(int $year, int $month): array
    {
        if ($month === 1) {
            return ['year' => $year - 1, 'month' => 12];
        }
        return ['year' => $year, 'month' => $month - 1];
    }

    private function getNextMonth(int $year, int $month): array
    {
        if ($month === 12) {
            return ['year' => $year + 1, 'month' => 1];
        }
        return ['year' => $year, 'month' => $month + 1];
    }
}
