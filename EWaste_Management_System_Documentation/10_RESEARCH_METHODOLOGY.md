# 10 — Research Methodology

## 1. Research purpose

Evaluate whether a constraint-aware collection-partner recommendation strategy improves assignment efficiency and constraint compliance compared with a simple first-come-first-served baseline, and assess whether the application preserves traceable workflow records under defined conditions.

## 2. Research question

Under the same set of requests, partners, service areas, capabilities and capacity rules, how does constraint-aware recommendation compare with first-come-first-served assignment in time to find a feasible partner, constraint violations, workload distribution and traceability completeness?

## 3. Research design

Use a controlled comparative experiment with repeatable synthetic datasets. If a partner pilot is feasible, conduct it only after permission and consent are obtained, and distinguish the pilot observations from synthetic results. The algorithm recommendation must not override hard eligibility rules.

## 4. Strategies compared

### Strategy A — First-come-first-served baseline

Consider eligible partners in a fixed, documented order, selecting the first that meets all hard constraints. The baseline must enforce the same safety and eligibility rules as the alternative; it is not acceptable for one strategy to bypass required verification.

### Strategy B — Constraint-aware recommendation

First filter out partners who fail hard rules. Then rank eligible partners using a documented score, for example:

- compatibility with requested category and required capability;
- service-area fit;
- capacity and availability;
- current workload;
- distance only if coordinates/data and a defensible method are available.

Define the exact formula, weights, tie-breaking rule and missing-data behavior before running the experiment. Do not treat an unverified partner as eligible based on a high score.

## 5. Variables and metrics

| Metric | Definition |
|---|---|
| Feasible assignment time | Time from request entering allocation to a valid partner selection |
| Recommendation latency | Processing time for the recommendation endpoint under the given workload |
| Hard-constraint violation count | Number of assignments that violate an enforced capability, service-area, verification or capacity constraint; expected to be zero for both strategies |
| Reassignment rate | Share of assignments that are later declined, cancelled or replaced, with reasons categorised |
| Workload imbalance | A predefined distribution metric across eligible partners, such as standard deviation of active assignments |
| Traceability completeness | Share of completed test workflows that include every evidence/history field required by the agreed checklist |
| API p50/p95 latency | Measured response-time percentiles for a documented workload |
| Error rate | Share of requests that fail for reasons beyond expected validation/conflict responses, with classification stated |

Do not add metrics after seeing results without documenting the change.

## 6. Dataset design

Generate synthetic requests and partners with controlled properties:

- Number of requests and partners.
- Categories and quantities.
- Service-area overlap.
- Different reviewed capabilities.
- Partner capacities and current workloads.
- Available/unavailable time windows.
- Missing, expired or rejected partner review states.
- Decline/reschedule cases and tie situations.

Use several dataset sizes and at least multiple repeat runs. Record the random seed, dataset generator version and a dataset hash if practical. The dataset must be identical for strategies within each comparison.

## 7. Experimental procedure

1. Freeze the application commit and configuration.
2. Generate and retain the test dataset.
3. Run the same dataset through Strategy A and Strategy B.
4. Execute repeated runs under equivalent hardware/load conditions.
5. Record raw timing, assignment results, errors and state/evidence records.
6. Run separate concurrent-assignment and recovery tests.
7. Calculate the predefined metrics and uncertainty/spread.
8. Visualise differences without hiding negative or inconclusive results.
9. Repeat a run to confirm reproducibility.

## 8. Analysis

Report sample sizes, medians/means as appropriate, variation and confidence intervals or other suitable uncertainty estimates where justified. Explain outliers, failed runs, hardware constraints and any deviations from the plan. A difference in one prototype environment does not prove the same improvement in every real operating context.

## 9. Validity threats

- Synthetic data may not represent real partners or geography.
- Ranking weights may favor the proposed strategy if selected after results are seen.
- Hardware, database size and warm caches affect timing.
- Partner availability data may be stale or self-reported.
- A small pilot may be too small to generalise.
- Recorded outcomes do not independently prove physical recycling occurred.

Mitigate these threats by predefining metrics/formula, documenting environment, retaining raw data, using identical datasets and explicitly qualifying the conclusions.

## 10. Ethics and reporting

Obtain necessary consent for interviews/pilots. Anonymise personal information. Do not publish private addresses or partner documents. Do not fabricate sample sizes or results. Every chart should be reproducible from raw data and analysis code. Include limitations and negative results in the final paper.
