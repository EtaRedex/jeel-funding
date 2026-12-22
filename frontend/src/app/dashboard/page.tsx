"use client";

import Link from "next/link";
import Image from "next/image";
import { useEffect, useState } from "react";
import { demoUser, Project } from "@/lib/mock-data";
import { getContributions, getProjects } from "@/lib/store";

export default function DashboardPage() {
  const [name, setName] = useState(demoUser.name);
  const [projects, setProjects] = useState<Project[]>([]);
  const [contributions, setContributions] = useState<any[]>([]);
  useEffect(() => {
    try {
      const user = JSON.parse(localStorage.getItem("aljeel-user") || "null");
      if (user?.name) setName(user.name);
    } catch {}
    setProjects(getProjects());
    setContributions(getContributions());
    const refresh = () => {
      setProjects(getProjects());
      setContributions(getContributions());
    };
    window.addEventListener("aljeel-data-change", refresh);
    return () => window.removeEventListener("aljeel-data-change", refresh);
  }, []);
  const myProjects = projects.filter(
    (p) => p.creator.toLowerCase() === name.toLowerCase(),
  );
  const total = contributions.reduce((sum, item) => sum + item.amount, 0);
  return (
    <main className="page-shell dashboard-page">
      <div className="dashboard-welcome">
        <div>
          <span className="eyebrow">Account overview</span>
          <h1>Hello, {name}.</h1>
          <p>Demo activity saved in this browser.</p>
        </div>
        <Link className="button button-primary" href="/create-project">
          Start a Project ↗
        </Link>
      </div>
      <div className="dashboard-stats">
        <article>
          <span>Projects supported</span>
          <strong>{contributions.length}</strong>
        </article>
        <article>
          <span>Total contributions</span>
          <strong>{total.toLocaleString()} MAD</strong>
        </article>
        <article>
          <span>Campaigns in this demo</span>
          <strong>{projects.length}</strong>
        </article>
      </div>
      <div className="dashboard-columns">
        <section>
          <div className="section-heading compact">
            <div>
              <span className="eyebrow">Your activity</span>
              <h2>Recent contributions</h2>
            </div>
            <Link href="/projets" className="text-link">
              Discover more ↗
            </Link>
          </div>
          {contributions.length ? (
            contributions.map((c, i) => (
              <article className="activity-row" key={`${c.projectId}-${i}`}>
                <span className="activity-mark">↗</span>
                <div>
                  <strong>{c.projectTitle}</strong>
                  <p>Demo contribution</p>
                </div>
                <b>{c.amount.toLocaleString()} MAD</b>
              </article>
            ))
          ) : (
            <div className="dashboard-empty">
              <p>You have not made a demo contribution yet.</p>
              <Link href="/projets" className="text-link">
                Explore projects ↗
              </Link>
            </div>
          )}
        </section>
        <section>
          <div className="section-heading compact">
            <div>
              <span className="eyebrow">Your ideas</span>
              <h2>Projects you started</h2>
            </div>
          </div>
          {myProjects.length ? (
            myProjects.map((p) => (
              <Link
                className="dashboard-project"
                href={`/projets/${p.id}`}
                key={p.id}
              >
                <Image src={p.image} alt={p.imageAlt || p.title} width={120} height={90} />
                <div>
                  <strong>{p.title}</strong>
                  <p>
                    {p.raised.toLocaleString()} / {p.goal.toLocaleString()} MAD
                  </p>
                </div>
              </Link>
            ))
          ) : (
            <div className="dashboard-empty">
              <p>Have an idea for your community?</p>
              <Link href="/create-project" className="text-link">
                Create a project ↗
              </Link>
            </div>
          )}
          <div className="dashboard-notice">
            <span className="eyebrow">A note from Aljeel</span>
            <p>
              This is a frontend demonstration. Your projects and simulated
              contributions are stored only in your browser.
            </p>
          </div>
        </section>
      </div>
    </main>
  );
}
