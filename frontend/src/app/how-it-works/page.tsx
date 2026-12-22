import Link from "next/link";
import Reveal from "@/components/Reveal";

const roles = [
  {
    number: "01",
    title: "For project makers",
    description:
      "Write a short project plan, set a funding goal and explain who will do the work. Add updates as the project moves along.",
    steps: [
      "Explain the project and its budget",
      "Set a goal and closing date",
      "Post updates for supporters",
    ],
  },
  {
    number: "02",
    title: "For funders",
    description:
      "Compare project plans, choose an amount and read updates from the team. In this preview, contributions are simulated.",
    steps: [
      "Read the project plan",
      "Choose a contribution amount",
      "Check the team's updates",
    ],
  },
  {
    number: "03",
    title: "For Aljeel",
    description:
      "Aljeel provides project pages, discovery tools and a place for campaign updates. This prototype stores contributions in the browser only.",
    steps: [
      "Show project needs and budgets",
      "Keep campaign information in one place",
      "Let teams post progress notes",
    ],
  },
];

export default function HowItWorksPage() {
  return (
    <main className="page-shell editorial-page">
      <section className="editorial-hero">
        <span className="eyebrow">How it works</span>
        <h1>From project plan to public campaign.</h1>
        <p>Project organisers post a plan. Supporters review it and choose whether to contribute.</p>
      </section>
      <div className="how-steps">
        {roles.map((role, index) => (
          <Reveal
            key={role.number}
            className={`how-card ${index % 2 ? "reverse" : ""}`}
          >
            <div className="how-number">{role.number}</div>
            <div>
              <span className="eyebrow">
                {index === 0
                  ? "Make it happen"
                  : index === 1
                    ? "Be part of it"
                    : "Bring it together"}
              </span>
              <h2>{role.title}</h2>
              <p>{role.description}</p>
              <ol>
                {role.steps.map((step) => (
                  <li key={step}>
                    <span>✓</span>
                    {step}
                  </li>
                ))}
              </ol>
            </div>
          </Reveal>
        ))}
      </div>
      <section className="closing-note">
        <span className="eyebrow">Browse current campaigns or add a project</span>
        <h2>Choose what to do next.</h2>
        <div className="hero-actions">
          <Link href="/projets" className="button button-primary">
            Explore Projects ↗
          </Link>
          <Link href="/create-project" className="button button-outline">
            Start a Project
          </Link>
        </div>
      </section>
    </main>
  );
}
