"use client";

import Image from "next/image";
import Link from "next/link";
import { useEffect, useState } from "react";
import Reveal from "@/components/Reveal";
import AnimatedStat from "@/components/AnimatedStat";
import {
  funders,
  initialProjects,
  platformStats,
  Project,
  sectors,
} from "@/lib/mock-data";
import { getProjects } from "@/lib/store";

function SectorIcon({ name }: { name: string }) {
  const common = { fill: "none", stroke: "currentColor", strokeWidth: 1.7, strokeLinecap: "round" as const, strokeLinejoin: "round" as const };
  const icons: Record<string, React.ReactNode> = {
    Education: <><path d="M3 6.5 12 3l9 3.5v11L12 21l-9-3.5z"/><path d="M12 3v18M3 6.5l9 3.4 9-3.4M7.5 8v5"/></>,
    Scholarships: <><path d="M3 8 12 3l9 5-9 5-9-5Z"/><path d="M6 10v5c3 3 9 3 12 0v-5M21 8v7"/></>,
    Healthcare: <><path d="M12 4v16M4 12h16"/><circle cx="12" cy="12" r="9"/></>,
    Agriculture: <><path d="M12 21v-9"/><path d="M12 13C5 13 4 8 4 5c5 0 9 2 8 8ZM12 16c0-6 3-9 8-9 0 5-2 9-8 9Z"/></>,
    "Renewable Energy": <><circle cx="12" cy="12" r="4"/><path d="M12 2v3M12 19v3M4.9 4.9 7 7m10 10 2.1 2.1M2 12h3m14 0h3M4.9 19.1 7 17m10-10 2.1-2.1"/></>,
    "Small Business": <><path d="M4 10h16v10H4zM3 10l2-6h14l2 6"/><path d="M8 20v-6h5v6"/></>,
    Technology: <><rect x="3" y="4" width="18" height="13" rx="1"/><path d="M8 21h8m-4-4v4m-5-9 3-3 2 2 3-4 2 2"/></>,
    Environment: <><path d="M20 4C10 4 4 7 4 14a6 6 0 0 0 6 6c7 0 10-6 10-16Z"/><path d="M4 20c3-5 7-8 12-11"/></>,
    Community: <><circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3 20v-2a6 6 0 0 1 12 0v2m0-5a5 5 0 0 1 6 5"/></>,
    "Arts & Culture": <><path d="M12 3v18M3 12h18M5.6 5.6l12.8 12.8M18.4 5.6 5.6 18.4"/><path d="m12 7 5 5-5 5-5-5z"/></>,
    "Water & Sanitation": <><path d="M12 3S6 10 6 14a6 6 0 0 0 12 0c0-4-6-11-6-11Z"/><path d="M9 15a3 3 0 0 0 3 3"/></>,
    "Women's Economic Empowerment": <><circle cx="12" cy="8" r="4"/><path d="M5 21a7 7 0 0 1 14 0m-7-9v9m-3-4h6"/></>,
    "Youth Entrepreneurship": <><path d="M5 18 19 6M8 6h11v11"/><path d="M4 4v16h16"/></>,
    "Housing & Social Development": <><path d="m3 11 9-8 9 8v9h-6v-6H9v6H3z"/><path d="M12 3v5"/></>,
    "Science & Research": <><path d="M9 3h6m-5 0v6l-6 10a2 2 0 0 0 2 3h12a2 2 0 0 0 2-3l-6-10V3"/><path d="M7 16h10"/></>,
  };
  return <svg aria-hidden="true" viewBox="0 0 24 24" width="26" height="26" {...common}>{icons[name] || icons.Community}</svg>;
}

function ProjectCard({ project }: { project: Project }) {
  const progress = Math.min(
    100,
    Math.round((project.raised / project.goal) * 100),
  );
  return (
    <Link href={`/projets/${project.id}`} className="project-card">
      <div className="project-image-wrap">
        <Image
          src={project.image}
          alt={project.imageAlt || project.title}
          width={720}
          height={460}
          className="project-image"
        />
        {project.boosted && <span className="image-badge">Aljeel Boosted</span>}
        {project.trending && <span className="trending-mark">Trending</span>}
      </div>
      <div className="project-card-copy">
        <div className="eyebrow-row">
          <span>{project.sector}</span>
          <span>
            {project.daysLeft ? `${project.daysLeft} days left` : "Funded"}
          </span>
        </div>
        <h3>{project.title}</h3>
        <p>{project.description}</p>
        <div className="project-meta">
          {project.organization} <span>·</span> {project.backers} funders
        </div>
        <div className="funding-row">
          <strong>{project.raised.toLocaleString()} MAD</strong>
          <span>{progress}%</span>
        </div>
        <div className="progress-track">
          <span style={{ width: `${progress}%` }} />
        </div>
        <div className="goal-label">
          of {project.goal.toLocaleString()} MAD goal
        </div>
      </div>
    </Link>
  );
}

export default function Home() {
  const [projects, setProjects] = useState<Project[]>(initialProjects);
  const [newsletterMessage, setNewsletterMessage] = useState("");
  const trending = projects.filter((project) => project.trending).slice(0, 5);
  const successful = projects
    .filter(
      (project) =>
        project.status === "successful" || project.status === "completed",
    )
    .sort((a, b) => b.raised / b.goal - a.raised / a.goal)
    .slice(0, 3);

  useEffect(() => {
    const refresh = () => setProjects(getProjects());
    refresh();
    window.addEventListener("aljeel-data-change", refresh);
    return () => window.removeEventListener("aljeel-data-change", refresh);
  }, []);

  return (
    <main>
      <section className="morocco-hero">
        <div className="morocco-hero-content">
          <span className="hero-location">MOROCCO · COMMUNITY PROJECTS</span>
          <h1>Fund projects<br />that <span>matter.</span></h1>
          <p>Local groups are raising money for school supplies, clinic visits, irrigation and more.</p>
          <div className="hero-actions">
            <Link href="/projets" className="button button-light">Browse projects <span aria-hidden="true">→</span></Link>
            <Link href="/create-project" className="hero-text-link">Start a project <span aria-hidden="true">↗</span></Link>
          </div>
          <span className="hero-note">15 sample campaigns · 15 causes</span>
        </div>
        <div className="morocco-hero-photo">
          <Image src="/brand/10-poster-plum-10.jpg" fill priority sizes="(max-width: 760px) 100vw, 52vw" className="morocco-hero-image" />
        </div>
      </section>

      <section className="quick-discover page-shell">
        <div className="quick-intro"><span className="eyebrow">Projects across Morocco</span><h2>Find a project<br/>you want to <b>back.</b></h2><Link href="/projets" className="text-link">See all projects <span>→</span></Link></div>
        <Link href="/projets?sector=Small%20Business" className="place-tile place-tile-large"><Image src="/images/marrakech-market.jpg" alt="Colorful market in Marrakesh" fill sizes="(max-width: 760px) 100vw, 38vw"/><span className="place-label">MARRAKECH <b>Small businesses</b></span></Link>
        <Link href="/projets?sector=Youth%20Entrepreneurship" className="place-tile"><Image src="/images/fes-medina.jpg" alt="Historic streets of Fès" fill sizes="(max-width: 760px) 100vw, 25vw"/><span className="place-label">FÈS <b>Young makers</b></span></Link>
        <Link href="/projets?sector=Housing%20%26%20Social%20Development" className="place-tile"><Image src="/images/atlas-kasbah.jpg" alt="Earthen buildings below the Atlas Mountains" fill sizes="(max-width: 760px) 100vw, 25vw"/><span className="place-label">ATLAS <b>Housing & repairs</b></span></Link>
      </section>
      <section id="impact" className="stats-section section-pad">
        <Reveal className="section-intro">
          <span className="eyebrow">Demo figures</span>
          <h2>
            A sample of the campaigns.
          </h2>
          <p>
            These figures are sample data for the frontend preview.
          </p>
          <span className="demo-note">
            Demo data · no real contributions have been processed
          </span>
        </Reveal>
        <div className="stats-grid">
          {platformStats.map((stat, index) => (
            <Reveal key={stat.label} delay={index * 55} className="stat-item">
              <span className="stat-number">
                <AnimatedStat value={stat.value} suffix={stat.suffix} />
              </span>
              <span className="stat-label">{stat.label}</span>
            </Reveal>
          ))}
        </div>
      </section>

      <section className="sector-section section-pad">
        <Reveal className="section-heading">
          <div>
            <span className="eyebrow">Browse by cause</span>
            <h2>
              Find work by <em>sector.</em>
            </h2>
          </div>
          <p>
            Choose a cause to see the projects asking for support.
          </p>
        </Reveal>
        <div className="sector-grid">
          {sectors.map((sector, index) => (
            <Reveal key={sector.name} delay={index * 45}>
              <Link
                href={`/projets?sector=${encodeURIComponent(sector.name)}`}
                className="sector-card"
              >
                <span className="sector-symbol"><SectorIcon name={sector.name} /></span>
                <span className="sector-name">{sector.name}</span>
                <span className="sector-desc">{sector.text}</span>
                <span className="sector-arrow">↗</span>
              </Link>
            </Reveal>
          ))}
        </div>
      </section>

      <section className="featured-section section-pad">
        <Reveal className="section-heading">
          <div>
            <span className="eyebrow">Open campaigns</span>
            <h2>
              Projects looking for support.
            </h2>
            <p>
              A selection from the sample campaigns.
            </p>
          </div>
          <Link className="text-link" href="/projets">
            See all projects →
          </Link>
        </Reveal>
        <div className="featured-grid">
          {trending.map((project, index) => (
            <Reveal key={project.id} delay={index * 65}>
              <ProjectCard project={project} />
            </Reveal>
          ))}
        </div>
      </section>

      <section className="funder-section section-pad">
        <Reveal className="section-heading">
          <div>
            <span className="eyebrow">Recent supporters</span>
            <h2>
              People who have contributed.
            </h2>
            <p>
              Names and contribution totals below are demonstration data.
            </p>
          </div>
          <Link href="/inscription" className="text-link">
            Create an account →
          </Link>
        </Reveal>
        <div className="funder-grid">
          {funders.map((funder, index) => (
            <Reveal key={funder.name} delay={index * 70}>
              <article className="funder-card">
                <div className="avatar">{funder.initials}</div>
                <div>
                  <h3>
                    {funder.name}
                    {funder.featured && (
                      <span className="supporter-tag">Community supporter</span>
                    )}
                  </h3>
                  <p>Supporting {funder.projects} community projects</p>
                  <strong>
                    {funder.amount.toLocaleString()} MAD contributed
                  </strong>
                </div>
              </article>
            </Reveal>
          ))}
        </div>
      </section>

      <section className="success-section section-pad">
        <Reveal className="section-heading">
          <div>
            <span className="eyebrow">Campaigns that reached their goal</span>
            <h2>
              Fully funded projects.
            </h2>
            <p>
              These sample campaigns have reached their funding targets.
            </p>
          </div>
          <Link href="/projets?tab=successful" className="text-link">
            View completed campaigns →
          </Link>
        </Reveal>
        <div className="success-grid">
          {successful.map((project, index) => (
            <Reveal key={project.id} delay={index * 80}>
              <Link href={`/projets/${project.id}`} className="success-card">
                <Image src={project.image} alt={project.imageAlt || project.title} width={650} height={410} />
                <div className="success-card-overlay">
                  <span>
                    {project.sector} · {project.backers} funders
                  </span>
                  <h3>{project.title}</h3>
                  <p>{project.impact}</p>
                  <strong>
                    {project.raised.toLocaleString()} MAD{" "}
                    <small>of {project.goal.toLocaleString()} MAD</small>
                  </strong>
                </div>
              </Link>
            </Reveal>
          ))}
        </div>
      </section>

      <section className="story-section">
        <div className="story-image">
          <Image
            src="/images/moroccan-weaver-woman.jpg"
            alt="A weaver at work on a Moroccan rug"
            fill
            sizes="(max-width: 800px) 100vw, 50vw"
          />
        </div>
        <Reveal className="story-copy">
          <span className="eyebrow">About Aljeel</span>
          <h2>
            A place to find local projects.
          </h2>
          <p>
            Aljeel Fund helps community groups share their plans and collect support.
          </p>
          <p>
            This preview uses sample campaigns and mock contribution totals.
          </p>
          <strong>Support work close to home.</strong>
          <Link href="/about" className="button button-light">
            Our story <span>↗</span>
          </Link>
        </Reveal>
      </section>

      <section className="final-cta section-pad">
        <Reveal>
          <span className="eyebrow">For project organisers</span>
          <h2>
            Have a project in mind?
          </h2>
          <p>
            Set out what you need, who it will help and how you plan to do it.
          </p>
          <Link href="/create-project" className="button button-light">
            Create a project <span>→</span>
          </Link>
        </Reveal>
        <Image
          src="/brand/aljeel-emblem.png"
          alt=""
          width={155}
          height={170}
          className="cta-emblem"
        />
      </section>

      <footer className="site-footer">
        <div className="footer-brand">
          <Image
            src="/brand/aljeel-wordmark.png"
            alt="Aljeel Fund"
            width={160}
            height={80}
          />
          <p>Support work close to home.</p>
          <span>Community projects in Morocco.</span>
        </div>
        <div className="footer-col">
          <strong>Discover</strong>
          <Link href="/projets">Explore Projects</Link>
          <Link href="/how-it-works">How It Works</Link>
          <Link href="/about">About Aljeel</Link>
        </div>
        <div className="footer-col">
          <strong>Get involved</strong>
          <Link href="/create-project">Start a Project</Link>
          <Link href="/inscription">Become a Funder</Link>
          <Link href="/dashboard">My dashboard</Link>
        </div>
        <div className="footer-col">
          <strong>Say hello</strong>
          <span>Marrakech, Morocco</span>
          <div className="social-links">
            <a href="https://instagram.com" aria-label="Instagram">
              ig
            </a>
            <a href="https://linkedin.com" aria-label="LinkedIn">
              in
            </a>
          </div>
        </div>
        <div className="footer-col newsletter-col">
          <strong>Notes from Aljeel</strong>
          <span>Project notes and updates.</span>
          <form
            className="newsletter-form"
            onSubmit={(event) => {
              event.preventDefault();
              setNewsletterMessage("Saved in this demo. Thanks.");
              event.currentTarget.reset();
            }}
          >
            <input
              type="email"
              required
              placeholder="Your email address"
              aria-label="Your email address"
            />
            <button type="submit" aria-label="Subscribe">
              ↗
            </button>
          </form>
          {newsletterMessage && <span role="status">{newsletterMessage}</span>}
        </div>
        <div className="footer-bottom">
          <span>© 2026 Aljeel Fund · Demonstration platform</span>
          <span>All figures and contributions are simulated.</span>
        </div>
      </footer>
    </main>
  );
}
