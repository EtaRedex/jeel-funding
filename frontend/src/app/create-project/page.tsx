"use client";

import Image from "next/image";
import Link from "next/link";
import { useRouter } from "next/navigation";
import { useState } from "react";
import { Project, sectors } from "@/lib/mock-data";
import { getProjects, saveProjects } from "@/lib/store";

export default function CreateProject() {
  const router = useRouter();
  const [preview, setPreview] = useState("");
  const [submitted, setSubmitted] = useState(false);
  const [error, setError] = useState("");
  async function previewImage(file?: File) {
    if (!file) return;
    const dataUrl = await new Promise<string>((resolve, reject) => {
      const reader = new FileReader();
      reader.onload = () => resolve(String(reader.result));
      reader.onerror = () => reject(new Error("Could not read image"));
      reader.readAsDataURL(file);
    });
    const image = new window.Image();
    image.src = dataUrl;
    await new Promise((resolve) => {
      image.onload = resolve;
    });
    const scale = Math.min(1, 1000 / image.width);
    const canvas = document.createElement("canvas");
    canvas.width = Math.round(image.width * scale);
    canvas.height = Math.round(image.height * scale);
    canvas
      .getContext("2d")
      ?.drawImage(image, 0, 0, canvas.width, canvas.height);
    setPreview(canvas.toDataURL("image/jpeg", 0.78));
  }

  function submit(event: React.FormEvent<HTMLFormElement>) {
    event.preventDefault();
    const form = new FormData(event.currentTarget);
    const title = String(form.get("title") || "").trim();
    const goal = Number(form.get("goal"));
    if (!title || goal < 500) {
      setError("Add a title and a funding goal of at least 500 MAD.");
      return;
    }
    const project: Project = {
      id: Date.now(),
      title,
      description: String(form.get("short") || ""),
      story: String(form.get("story") || ""),
      organization: String(form.get("organization") || "Community project"),
      creator: String(form.get("creator") || "Project creator"),
      sector: String(form.get("sector") || "Community"),
      image:
        preview || "/images/atlas-kasbah.jpg",
      goal,
      raised: 0,
      backers: 0,
      daysLeft: Number(form.get("duration") || 45),
      status: "active",
      trending: false,
      boosted: false,
      publishedAt: new Date().toISOString(),
      impact: String(
        form.get("impact") || "A positive change for the community.",
      ),
      milestones: [
        "Prepare with the local community",
        "Purchase project materials",
        "Begin the project work",
        "Share results and learning",
      ],
    };
    saveProjects([project, ...getProjects()]);
    setSubmitted(true);
  }
  if (submitted)
    return (
      <main className="page-shell submission-success">
        <div className="success-mark">✓</div>
        <span className="eyebrow">Project saved</span>
        <h1>Your campaign is in the demo list.</h1>
        <p>
          Your project has been added to this browser's demo catalogue. No payment service is connected.
        </p>
        <div className="hero-actions">
          <Link className="button button-primary" href="/projets">
            Explore projects
          </Link>
          <Link className="button button-outline" href="/dashboard">
            Go to dashboard
          </Link>
        </div>
      </main>
    );
  return (
    <main className="page-shell create-page">
      <div className="form-intro">
        <span className="eyebrow">For project organisers</span>
        <h1>Tell people what you need.</h1>
        <p>Describe the work, set a budget and add a cover photo. This demo saves the campaign in this browser.</p>
      </div>
      <form className="submission-form" onSubmit={submit}>
        <section>
          <span className="form-step">01 · The idea</span>
          <h2>What are you working on?</h2>
          <label className="field-label">
            Project title
            <input
              name="title"
              required
              maxLength={100}
              placeholder="A short, clear name for your project"
            />
          </label>
          <label className="field-label">
            Sector
            <select name="sector">
              {sectors.map((sector) => (
                <option key={sector.name}>{sector.name}</option>
              ))}
            </select>
          </label>
          <label className="field-label">
            Short description
            <textarea
              name="short"
              required
              maxLength={220}
              rows={3}
              placeholder="What should someone understand in a few seconds?"
            />
          </label>
          <label className="field-label">
            Full project story
            <textarea
              name="story"
              required
              rows={6}
              placeholder="Share the need, your approach and the people involved."
            />
          </label>
        </section>
        <section>
          <span className="form-step">02 · The plan</span>
          <h2>Set a goal and deadline.</h2>
          <div className="form-two-col">
            <label className="field-label">
              Funding goal (MAD)
              <input
                name="goal"
                required
                type="number"
                min="500"
                step="100"
                placeholder="50000"
              />
            </label>
            <label className="field-label">
              Campaign duration (days)
              <select name="duration">
                <option value="30">30 days</option>
                <option value="45">45 days</option>
                <option value="60">60 days</option>
              </select>
            </label>
          </div>
          <label className="field-label">
            Expected impact
            <textarea
              name="impact"
              rows={3}
              placeholder="List what the budget will pay for and who will benefit."
            />
          </label>
        </section>
        <section>
          <span className="form-step">03 · The people</span>
          <h2>Who is leading this work?</h2>
          <div className="form-two-col">
            <label className="field-label">
              Creator name
              <input name="creator" required placeholder="Your name" />
            </label>
            <label className="field-label">
              Organization
              <input
                name="organization"
                placeholder="Group or association (optional)"
              />
            </label>
          </div>
          <label className="field-label">
            Cover image
            <input
              type="file"
              required
              accept="image/*"
              onChange={(event) => {
                void previewImage(event.target.files?.[0]).catch(() =>
                  setError("That image could not be loaded. Try another file."),
                );
              }}
            />
          </label>
          {preview && (
            <div className="image-preview">
              <Image
                src={preview}
                alt="Project cover preview"
                fill
                sizes="600px"
              />
            </div>
          )}
        </section>
        {error && (
          <p className="form-error" role="alert">
            {error}
          </p>
        )}
        <div className="form-submit">
          <p>
            Submitting saves this project to your browser only. No account or
            payment is required.
          </p>
          <button className="button button-primary" type="submit">
            Create project <span>↗</span>
          </button>
        </div>
      </form>
    </main>
  );
}
