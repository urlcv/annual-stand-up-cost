# urlcv/annual-stand-up-cost

Estimate how much your team spends on daily stand-ups every year.

> **Live demo:** [urlcv.com/tools/annual-stand-up-cost](https://urlcv.com/tools/annual-stand-up-cost)  
> This package powers the free Annual Stand-up Cost Calculator tool on **[URLCV](https://urlcv.com)** — the recruitment platform that helps agencies present candidates professionally.

---

## What this tool does

The Annual Stand-up Cost Calculator turns daily stand-ups into an annual number:  
**"Your daily stand-ups cost the company £X per year."**

You provide:

- **Attendees** — number of people in the stand-up
- **Average salary per person** — annual salary
- **Stand-up duration** — minutes per stand-up (adjustable: compare 10 vs 20 min)
- **Working weeks per year** — used to derive hourly rate (default 48)

The tool uses your chosen duration (default 15 min), 5 days per week, and calculates:

- Total annual cost
- Cost per stand-up
- Cost per week
- Cost per person (annual)

All calculations run in the browser via Alpine.js — no server round-trip and no data is stored.

---

## Live tool

Use the hosted version at:

- **[urlcv.com/tools/annual-stand-up-cost](https://urlcv.com/tools/annual-stand-up-cost)**

---

## Installation

```bash
composer require urlcv/annual-stand-up-cost
```

In a Laravel app the service provider is auto-discovered and registers the Blade view used by URLCV.

---

## Formula

- Duration per stand-up (configurable, default 15 minutes)
- 5 stand-ups per week
- `standUpsPerYear = weeksPerYear × 5` (e.g. 48 × 5 = 240)
- `hourlyRate = salary / (weeksPerYear × 37.5)`
- `perStandUpCost = attendees × 0.25 hours × hourlyRate`
- `annualCost = perStandUpCost × standUpsPerYear`

---

## About URLCV

[URLCV](https://urlcv.com) is a recruitment platform for agencies. It helps recruiters present candidates professionally with branded shortlists, structured CV parsing, and candidate tracking.

Explore all free tools at **[urlcv.com/tools](https://urlcv.com/tools)**.

---

## License

MIT — use, modify, and integrate freely in your own projects.
