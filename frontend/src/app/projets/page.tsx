"use client";

import Image from "next/image";
import Link from "next/link";
import { useEffect, useMemo, useState } from "react";
import { Project, sectors } from "@/lib/mock-data";
import { getProjects } from "@/lib/store";

const tabs = [
  "All Projects",
  "Trending",
  "Newest",
  "Most Funded",
  "Ending Soon",
  "Successful",
  "Aljeel Boosted",
];

export default function ExploreProjects() {
  const [projects, setProjects] = useState<Project[]>([]);
  const [tab, setTab] = useState("All Projects");
  const [search, setSearch] = useState("");
  const [sector, setSector] = useState("");
  const [sort, setSort] = useState("Most popular");
  const [boosted, setBoosted] = useState(false);
  const [trendingOnly, setTrendingOnly] = useState(false);
  const [minRaised, setMinRaised] = useState("");
  const [maxGoal, setMaxGoal] = useState("");
  const [mobileFilters, setMobileFilters] = useState(false);
  const [limit, setLimit] = useState(9);

  useEffect(() => {
    const params = new URLSearchParams(window.location.search);
    if (params.get("tab") === "successful") setTab("Successful");
    if (params.has("sector")) setSector(params.get("sector") || "");
    const refresh = () => setProjects(getProjects());
    refresh();
    window.addEventListener("aljeel-data-change", refresh);
    return () => window.removeEventListener("aljeel-data-change", refresh);
  }, []);

  const filtered = useMemo(() => {
    let result = [...projects];
    const term = search.toLowerCase().trim();
    if (term)
      result = result.filter((p) =>
        [p.title, p.description, p.organization, p.creator, p.sector]
          .join(" ")
          .toLowerCase()
          .includes(term),
      );
    if (sector)
      result = result.filter(
        (p) => p.sector.toLowerCase() === sector.toLowerCase(),
      );
    if (boosted || tab === "Aljeel Boosted")
      result = result.filter((p) => p.boosted);
    if (trendingOnly || tab === "Trending")
      result = result.filter((p) => p.trending);
    if (tab === "Successful")
      result = result.filter((p) => p.status !== "active");
    if (tab === "Ending Soon")
      result = result.filter((p) => p.status === "active" && p.daysLeft <= 14);
    if (minRaised) result = result.filter((p) => p.raised >= Number(minRaised));
    if (maxGoal) result = result.filter((p) => p.goal <= Number(maxGoal));
    const activeSort =
      tab === "Newest"
        ? "Most recently published"
        : tab === "Most Funded"
          ? "Highest funded"
          : tab === "Ending Soon"
            ? "Ending soonest"
            : sort;
    if (activeSort === "Most recently published")
      result.sort((a, b) => b.publishedAt.localeCompare(a.publishedAt));
    if (activeSort === "Highest funded")
      result.sort((a, b) => b.raised - a.raised);
    if (activeSort === "Lowest funded")
      result.sort((a, b) => a.raised - b.raised);
    if (activeSort === "Ending soonest")
      result.sort((a, b) => a.daysLeft - b.daysLeft);
    if (activeSort === "Most popular")
      result.sort((a, b) => b.backers - a.backers);
    return result;
  }, [
    projects,
    search,
    sector,
    boosted,
    trendingOnly,
    tab,
    minRaised,
    maxGoal,
    sort,
  ]);

  function clearFilters() {
    setSearch("");
    setSector("");
    setBoosted(false);
    setTrendingOnly(false);
    setMinRaised("");
    setMaxGoal("");
    setTab("All Projects");
  }

  return (
    <main className="page-shell">
      <section className="discover-hero">
        <div>
          <span className="eyebrow">Project directory</span>
          <h1>Find a project to support.</h1>
          <p>Browse the plans, compare funding goals and read what each team intends to do.</p>
          <div className="discover-count">
            {projects.length} sample campaigns <span>·</span> {sectors.length} causes
          </div>
          <p className="demo-note">Sample campaign details and illustrative stock photos. No real contributions are processed.</p>
        </div>
        <div className="discover-photo">
          <Image
            src="/images/fes-street-market.jpg"
            alt="Market street in Fès"
            fill
            sizes="(max-width: 700px) 100vw, 45vw"
          />
        </div>
      </section>
      <div className="discover-search">
        <span>⌕</span>
        <input
          value={search}
          onChange={(e) => {
            setSearch(e.target.value);
            setLimit(9);
          }}
          placeholder="Search by project, place, creator or cause"
        />
        <button
          onClick={() => setMobileFilters(!mobileFilters)}
          className="mobile-filter-button"
        >
          Filters {mobileFilters ? "−" : "+"}
        </button>
      </div>
      <div className="discovery-layout">
        <aside
          className={`filter-panel ${mobileFilters ? "filters-open" : ""}`}
        >
          <div className="filter-title">
            <strong>Refine your search</strong>
            <button onClick={clearFilters}>Clear all</button>
          </div>
          <details open>
            <summary>Sector</summary>
            <div className="filter-options">
              <button
                className={!sector ? "filter-option selected" : "filter-option"}
                onClick={() => setSector("")}
              >
                All sectors
              </button>
              {sectors.map((s) => (
                <button
                  key={s.name}
                  className={
                    sector === s.name
                      ? "filter-option selected"
                      : "filter-option"
                  }
                  onClick={() => setSector(s.name)}
                >
                  {s.name}
                </button>
              ))}
            </div>
          </details>
          <details open>
            <summary>Funding</summary>
            <label className="filter-label">
              Minimum amount raised (MAD)
              <input
                type="number"
                value={minRaised}
                onChange={(e) => setMinRaised(e.target.value)}
                placeholder="e.g. 10,000"
              />
            </label>
            <label className="filter-label">
              Maximum project goal (MAD)
              <input
                type="number"
                value={maxGoal}
                onChange={(e) => setMaxGoal(e.target.value)}
                placeholder="e.g. 150,000"
              />
            </label>
          </details>
          <details open>
            <summary>Project type</summary>
            <label className="check-option">
              <input
                type="checkbox"
                checked={boosted}
                onChange={(e) => setBoosted(e.target.checked)}
              />{" "}
              Aljeel Boosted
            </label>
            <label className="check-option">
              <input
                type="checkbox"
                checked={trendingOnly}
                onChange={(e) => setTrendingOnly(e.target.checked)}
              />{" "}
              Trending
            </label>
          </details>
        </aside>
        <section className="discover-results">
          <div className="discover-tabs">
            {tabs.map((item) => (
              <button
                key={item}
                className={tab === item ? "active" : ""}
                onClick={() => {
                  setTab(item);
                  setLimit(9);
                }}
              >
                {item}
              </button>
            ))}
          </div>
          <div className="results-meta">
            <span>
              <strong>{filtered.length}</strong> projects found
            </span>
            <label>
              Sort by{" "}
              <select value={sort} onChange={(e) => setSort(e.target.value)}>
                <option>Most popular</option>
                <option>Most recently published</option>
                <option>Highest funded</option>
                <option>Lowest funded</option>
                <option>Ending soonest</option>
              </select>
            </label>
          </div>
          {filtered.length ? (
            <div className="discover-grid">
              {filtered.slice(0, limit).map((p) => (
                <Link
                  href={`/projets/${p.id}`}
                  key={p.id}
                  className="project-card"
                >
                  <div className="project-image-wrap">
                    <Image
                      src={p.image}
                      alt={p.imageAlt || p.title}
                      width={720}
                      height={460}
                      className="project-image"
                    />
                    {p.boosted && (
                      <span className="image-badge">Aljeel Boosted</span>
                    )}
                    {p.trending && (
                      <span className="trending-mark">Trending</span>
                    )}
                  </div>
                  <div className="project-card-copy">
                    <div className="eyebrow-row">
                      <span>{p.sector}</span>
                      <span>
                        {p.daysLeft ? `${p.daysLeft} days left` : "Funded"}
                      </span>
                    </div>
                    <h3>{p.title}</h3>
                    <p>{p.description}</p>
                    <div className="project-meta">
                      {p.organization} · {p.backers} funders
                    </div>
                    <div className="funding-row">
                      <strong>{p.raised.toLocaleString()} MAD</strong>
                      <span>
                        {Math.min(100, Math.round((p.raised / p.goal) * 100))}%
                      </span>
                    </div>
                    <div className="progress-track">
                      <span
                        style={{
                          width: `${Math.min(100, (p.raised / p.goal) * 100)}%`,
                        }}
                      />
                    </div>
                    <div className="goal-label">
                      of {p.goal.toLocaleString()} MAD goal
                    </div>
                  </div>
                </Link>
              ))}
            </div>
          ) : (
            <div className="empty-state">
              <h2>No projects match those filters.</h2>
              <p>Change the search or clear a filter to see more campaigns.</p>
              <button className="button button-primary" onClick={clearFilters}>
                Clear filters
              </button>
            </div>
          )}
          {filtered.length > limit && (
            <button
              className="button button-outline load-more"
              onClick={() => setLimit(limit + 6)}
            >
              Load more projects
            </button>
          )}
        </section>
      </div>
    </main>
  );
}
