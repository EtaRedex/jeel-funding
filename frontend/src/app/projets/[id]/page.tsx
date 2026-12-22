"use client";

import Image from "next/image";
import Link from "next/link";
import { useParams } from "next/navigation";
import { useEffect, useMemo, useState } from "react";
import { Project } from "@/lib/mock-data";
import { getProjects, recordContribution, saveProjects } from "@/lib/store";

export default function ProjectDetail() {
  const params = useParams<{ id: string }>();
  const [projects, setProjects] = useState<Project[]>([]);
  const [amount, setAmount] = useState(500);
  const [name, setName] = useState("");
  const [message, setMessage] = useState("");
  const [anonymous, setAnonymous] = useState(false);
  const [showConfirm, setShowConfirm] = useState(false);
  const [toast, setToast] = useState("");
  useEffect(() => setProjects(getProjects()), []);
  const project = useMemo(
    () => projects.find((p) => p.id === Number(params.id)),
    [projects, params.id],
  );
  if (!project)
    return (
      <main className="page-shell empty-state">
        <h1>Project not found</h1>
        <Link href="/projets">Back to projects</Link>
      </main>
    );
  const percent = Math.min(
    100,
    Math.round((project.raised / project.goal) * 100),
  );
  const related = projects
    .filter((p) => p.id !== project.id && p.sector === project.sector)
    .slice(0, 3);
  const activeProject = project;
  function confirmContribution() {
    if (amount < 20 || !Number.isFinite(amount)) {
      setToast("Choose an amount of at least 20 MAD.");
      setShowConfirm(false);
      return;
    }
    const remaining = activeProject.goal - activeProject.raised;
    if (amount > remaining) {
      setToast(
        `This project has ${remaining.toLocaleString()} MAD left to reach its goal.`,
      );
      setShowConfirm(false);
      return;
    }
    const next = projects.map((p) =>
      p.id === activeProject.id
        ? {
            ...p,
            raised: p.raised + amount,
            backers: p.backers + 1,
            status:
              p.raised + amount >= p.goal ? ("successful" as const) : p.status,
            daysLeft: p.raised + amount >= p.goal ? 0 : p.daysLeft,
          }
        : p,
    );
    saveProjects(next);
    recordContribution({
      projectId: activeProject.id,
      projectTitle: activeProject.title,
      amount,
      name: anonymous ? "Anonymous supporter" : name || "Aljeel supporter",
      message,
      date: new Date().toISOString(),
    });
    setProjects(next);
    setShowConfirm(false);
    setToast(
      `Thank you — your ${amount.toLocaleString()} MAD demonstration contribution was recorded.`,
    );
    setAmount(500);
    setMessage("");
    window.setTimeout(() => setToast(""), 4500);
  }
  return (
    <main className="page-shell detail-page">
      <div className="detail-back">
        <Link href="/projets">← Discover projects</Link>
        <span> / {project.sector}</span>
      </div>
      <div className="detail-cover">
        <Image src={project.image} alt={project.imageAlt || project.title} fill priority sizes="100vw" />
        <div className="cover-tint" />
        <div className="detail-cover-copy">
          <span className="eyebrow">
            {project.sector} · {project.organization}
          </span>
          <h1>{project.title}</h1>
          <p>Led by {project.creator}</p>
          {project.boosted && (
            <span className="image-badge">Aljeel Boosted</span>
          )}
        </div>
      </div>
      {project.imageCredit && <p className="photo-credit">Illustrative stock photo · {project.imageCredit}. It does not document the project team or location.</p>}
      <div className="detail-layout">
        <div className="detail-main">
          <div className="detail-impact">
            <span className="eyebrow">Project plan</span>
            <h2>What the team wants to do.</h2>
            <p>{project.story}</p>
            <p>{project.impact}</p>
          </div>
          <div className="detail-block">
            <span className="eyebrow">What happens next</span>
            <h2>Project milestones</h2>
            <ol className="milestone-list">
              {project.milestones.map((milestone, i) => (
                <li key={milestone}>
                  <span>{String(i + 1).padStart(2, "0")}</span>
                  <div>
                    <strong>{milestone}</strong>
                    <p>The campaign team will post progress here.</p>
                  </div>
                </li>
              ))}
            </ol>
          </div>
          <div className="detail-block">
            <span className="eyebrow">Updates</span>
            <h2>Campaign updates</h2>
            <article className="update-card">
              <p>No updates have been posted for this sample campaign.</p>
            </article>
          </div>
        </div>
        <aside className="contribution-panel">
          <span className="eyebrow">Make a demo contribution</span>
          <div className="detail-raised">
            {project.raised.toLocaleString()} <small>MAD raised</small>
          </div>
          <div className="progress-track large">
            <span style={{ width: `${percent}%` }} />
          </div>
          <div className="funding-row">
            <span>{percent}% funded</span>
            <span>{project.backers.toLocaleString()} funders</span>
          </div>
          <div className="detail-goal">
            Goal <strong>{project.goal.toLocaleString()} MAD</strong>
          </div>
          <p className="days-remain">
            {project.daysLeft
              ? `${project.daysLeft} days remaining`
              : "Campaign successfully funded"}
          </p>
          <form
            onSubmit={(e) => {
              e.preventDefault();
              setShowConfirm(true);
            }}
          >
            <label className="field-label">Choose an amount</label>
            <div className="amount-options">
              {[100, 250, 500, 1000].map((v) => (
                <button
                  type="button"
                  key={v}
                  className={
                    amount === v ? "amount-choice selected" : "amount-choice"
                  }
                  onClick={() => setAmount(v)}
                >
                  {v}
                </button>
              ))}
            </div>
            <label className="field-label">
              Or enter an amount (MAD)
              <input
                type="number"
                min="20"
                value={amount}
                onChange={(e) => setAmount(Number(e.target.value))}
              />
            </label>
            <label className="field-label">
              Your name
              <input
                value={name}
                onChange={(e) => setName(e.target.value)}
                placeholder="Name (optional)"
              />
            </label>
            <label className="field-label">
              A note for the team
              <textarea
                value={message}
                onChange={(e) => setMessage(e.target.value)}
                rows={2}
                placeholder="Leave a kind message"
              />
            </label>
            <label className="check-option">
              <input
                type="checkbox"
                checked={anonymous}
                onChange={(e) => setAnonymous(e.target.checked)}
              />{" "}
              Contribute anonymously
            </label>
            <button className="button button-primary full-width" type="submit">
              Support this project <span>↗</span>
            </button>
            <p className="simulation-note">
              This is a demonstration only. No payment is processed.
            </p>
          </form>
        </aside>
      </div>
      <section className="detail-related">
        <div className="section-heading">
          <div>
            <span className="eyebrow">More in this category</span>
            <h2>Other projects in {project.sector}</h2>
          </div>
        </div>
        <div className="discover-grid">
          {related.map((p) => (
            <Link href={`/projets/${p.id}`} key={p.id} className="project-card">
              <div className="project-image-wrap">
                <Image
                  src={p.image}
                  alt={p.imageAlt || p.title}
                  width={600}
                  height={400}
                  className="project-image"
                />
              </div>
              <div className="project-card-copy">
                <span className="eyebrow">{p.sector}</span>
                <h3>{p.title}</h3>
                <p>{p.description}</p>
              </div>
            </Link>
          ))}
        </div>
      </section>
      {showConfirm && (
        <div className="modal-backdrop" role="presentation">
          <div
            className="modal-card"
            role="dialog"
            aria-modal="true"
            aria-labelledby="confirm-title"
          >
            <button
              className="modal-close"
              onClick={() => setShowConfirm(false)}
              aria-label="Close"
            >
              ×
            </button>
            <span className="eyebrow">Demonstration contribution</span>
            <h2 id="confirm-title">Confirm this demo contribution?</h2>
            <p>
              You are about to record{" "}
              <strong>{amount.toLocaleString()} MAD</strong> for “
              {project.title}”. This is a local simulation; no money will be
              taken.
            </p>
            <div className="modal-actions">
              <button
                className="button button-outline"
                onClick={() => setShowConfirm(false)}
              >
                Go back
              </button>
              <button
                className="button button-primary"
                onClick={confirmContribution}
              >
                Confirm support
              </button>
            </div>
          </div>
        </div>
      )}
      {toast && (
        <div className="toast" role="status">
          {toast}
        </div>
      )}
    </main>
  );
}
