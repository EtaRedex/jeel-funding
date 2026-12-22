export type ProjectStatus = "active" | "successful" | "completed";

export type Project = {
  id: number;
  title: string;
  description: string;
  story: string;
  organization: string;
  creator: string;
  sector: string;
  image: string;
  imageAlt?: string;
  imageCredit?: string;
  goal: number;
  raised: number;
  backers: number;
  daysLeft: number;
  status: ProjectStatus;
  trending: boolean;
  boosted: boolean;
  publishedAt: string;
  impact: string;
  milestones: string[];
};

export const sectors = [
  { name: "Education", icon: "book", text: "Classrooms, books and learning support." },
  { name: "Scholarships", icon: "cap", text: "Help students cover the cost of study." },
  { name: "Healthcare", icon: "cross", text: "Clinics, equipment and access to care." },
  { name: "Agriculture", icon: "sprout", text: "Tools and water for local farms." },
  { name: "Renewable Energy", icon: "sun", text: "Solar power for homes and public spaces." },
  { name: "Small Business", icon: "shop", text: "Equipment and stock for local shops." },
  { name: "Technology", icon: "laptop", text: "Digital skills and practical tools." },
  { name: "Environment", icon: "leaf", text: "Local work to care for land and water." },
  { name: "Community", icon: "people", text: "Shared spaces and neighborhood services." },
  { name: "Arts & Culture", icon: "tile", text: "Keep local craft and cultural work going." },
  { name: "Water & Sanitation", icon: "water", text: "Reliable water and safer sanitation." },
  { name: "Women's Economic Empowerment", icon: "women", text: "Tools and training for women-led work." },
  { name: "Youth Entrepreneurship", icon: "arrow", text: "Start-up costs for young founders." },
  { name: "Housing & Social Development", icon: "home", text: "Repairs and improvements to local homes." },
  { name: "Science & Research", icon: "atom", text: "Support fieldwork and local research." },
];

// All figures and campaign profiles below are mock data for the frontend demo.
// Photos are illustrative stock images, not documentary images of these projects.
export const initialProjects: Project[] = [
  {
    id: 1, title: "Reading club at the community school",
    description: "A weekly reading group needs books in Arabic and French, floor cushions and a lockable bookcase.",
    story: "The school has a room that can be used after lessons. The parent committee is organizing weekly reading sessions for children who have limited access to books at home. This campaign covers a starter library, storage and materials for the first term.",
    organization: "Association Tifawt", creator: "Hind Aït Lahcen", sector: "Education",
    image: "/images/projects/school-classroom.jpg", imageAlt: "Pupils seated at desks in a classroom", imageCredit: "Kwaku Griffin / Pexels",
    goal: 48000, raised: 32600, backers: 84, daysLeft: 19, status: "active", trending: true, boosted: true, publishedAt: "2026-11-28",
    impact: "Books and supplies for a weekly reading group.", milestones: ["Choose books with teachers", "Fit shelves and reading corner", "Begin weekly sessions", "Share a term update"],
  },
  {
    id: 2, title: "Travel grants for rural secondary students",
    description: "Twelve students need help with bus fares and school supplies to attend the nearest secondary school.",
    story: "Families in the area have asked the local association to coordinate travel support for students continuing their studies after primary school. The campaign will cover a term of bus fares, notebooks and exam fees for 12 students. The association will share receipts without publishing students' personal details.",
    organization: "Tazrout Parents' Association", creator: "Rachid El Amrani", sector: "Scholarships",
    image: "/images/projects/rural-outdoor-class.jpg", imageAlt: "A teacher and pupils taking part in an outdoor lesson", imageCredit: "Safari Consoler / Pexels",
    goal: 76000, raised: 28900, backers: 61, daysLeft: 32, status: "active", trending: true, boosted: false, publishedAt: "2026-12-02",
    impact: "One term of transport and school supplies for 12 students.", milestones: ["Confirm eligibility with families", "Purchase term passes and supplies", "Check in with students and school", "Share costs without personal details"],
  },
  {
    id: 3, title: "Monthly clinic visits in the High Atlas",
    description: "Fuel, basic diagnostic supplies and transport for a nurse-led clinic route serving four villages.",
    story: "The nearest health centre is a long trip for many families. A local association is arranging monthly visits with a nurse and a midwife. This fund covers transport and basic supplies; clinical services remain under the supervision of licensed health staff.",
    organization: "Atlas Health Circle", creator: "Samira Benjelloun", sector: "Healthcare",
    image: "/images/projects/rural-clinic.jpg", imageAlt: "A healthcare worker reviewing a patient's chart", imageCredit: "cottonbro studio / Pexels",
    goal: 112000, raised: 67500, backers: 129, daysLeft: 26, status: "active", trending: true, boosted: false, publishedAt: "2026-11-21",
    impact: "Transport and supplies for four monthly village visits.", milestones: ["Confirm route with village contacts", "Purchase approved supplies", "Start monthly visits", "Report visit numbers and costs"],
  },
  {
    id: 4, title: "Drip lines for the Tameslohte growers",
    description: "A shared irrigation kit will help 18 small farms use water more carefully through the dry months.",
    story: "Members of the growers' group have mapped the plots and agreed to share maintenance. The campaign pays for a pump, filters and drip lines. The cooperative will manage installation and keep a public maintenance log.",
    organization: "Tameslohte Growers' Group", creator: "Younes Ouhammou", sector: "Agriculture",
    image: "/images/projects/irrigated-field.jpg", imageAlt: "A field being watered by an irrigation system", imageCredit: "French Sweetie / Pexels",
    goal: 98000, raised: 74100, backers: 156, daysLeft: 14, status: "active", trending: true, boosted: true, publishedAt: "2026-11-19",
    impact: "A shared irrigation system for 18 small farms.", milestones: ["Mark plots and water points", "Purchase pump and drip lines", "Install with the growers' group", "Publish water-use and upkeep notes"],
  },
  {
    id: 5, title: "Solar lights for the Tamraght study room",
    description: "Six rooftop panels and batteries will keep the evening study room lit during power cuts.",
    story: "The neighborhood study room is used by students preparing for exams. Its manager has received installation quotes and will publish the final supplier choice before ordering. Funding covers panels, batteries, safe wiring and installation.",
    organization: "Tamraght Learning Room", creator: "Meryem Aït Ali", sector: "Renewable Energy",
    image: "/images/projects/solar-panels.jpg", imageAlt: "Solar panels installed on a tiled roof", imageCredit: "Budget Bizar / Pexels",
    goal: 88000, raised: 88000, backers: 176, daysLeft: 0, status: "successful", trending: false, boosted: false, publishedAt: "2026-12-06",
    impact: "Evening lighting for a shared study room.", milestones: ["Review installer proposals", "Order panels and batteries", "Complete installation and safety check", "Share the first month's use"],
  },
  {
    id: 6, title: "A sewing room for the Bab Doukkala cooperative",
    description: "Three industrial machines and repair parts will help a Marrakesh cooperative take on larger orders.",
    story: "The cooperative currently shares one domestic machine between its members. Its plan is to add three industrial machines and run an open training day for new members. Orders and machine use will be tracked by the cooperative.",
    organization: "Bab Doukkala Makers Cooperative", creator: "Latifa El Fassi", sector: "Small Business",
    image: "/images/marrakech-market.jpg", imageAlt: "Textiles and goods displayed in a Marrakesh souk", imageCredit: "Yassine Oukhadjou / Pexels",
    goal: 64000, raised: 42100, backers: 94, daysLeft: 29, status: "active", trending: false, boosted: true, publishedAt: "2026-11-12",
    impact: "Shared production equipment for a local cooperative.", milestones: ["Confirm machine specifications", "Purchase and set up equipment", "Hold a member training day", "Report orders completed"],
  },
  {
    id: 7, title: "Coding workshops at the youth centre",
    description: "A small set of refurbished laptops will let teenagers practise web basics and office software.",
    story: "The centre already runs weekend tutoring. Volunteers are adding a practical computer session for 20 learners, using refurbished laptops and free learning tools. The budget covers devices, repairs and a secure charging cabinet.",
    organization: "Safi Youth Centre", creator: "Omar Belkacem", sector: "Technology",
    image: "/images/projects/technology-learning.jpg", imageAlt: "A person working at a laptop computer", imageCredit: "ThisIsEngineering / Pexels",
    goal: 57000, raised: 36600, backers: 73, daysLeft: 38, status: "active", trending: false, boosted: false, publishedAt: "2026-12-01",
    impact: "Refurbished laptops and weekly lessons for 20 learners.", milestones: ["Collect and test donated devices", "Buy needed repairs and accessories", "Start weekly sessions", "Share attendance and lesson plan"],
  },
  {
    id: 8, title: "Native trees for the Aït Ourir watershed",
    description: "Local volunteers will plant and care for 300 native seedlings along an erosion-prone slope.",
    story: "A village committee and local nursery have selected native species suited to the site. The campaign funds seedlings, tools and a water tank for the first summer. The group will record survival rates rather than count planting day alone.",
    organization: "Aït Ourir Watershed Group", creator: "Khadija Naciri", sector: "Environment",
    image: "/images/projects/tree-planting.jpg", imageAlt: "A volunteer planting a young tree in dry ground", imageCredit: "muhammed diler / Pexels",
    goal: 39000, raised: 27400, backers: 67, daysLeft: 17, status: "active", trending: false, boosted: false, publishedAt: "2026-11-30",
    impact: "Plant and monitor 300 native seedlings.", milestones: ["Prepare site and species list", "Buy seedlings and tools", "Plant with village volunteers", "Check survival after summer"],
  },
  {
    id: 9, title: "A safer footpath to the bus stop",
    description: "Street lights and a repaired 240-metre path will make the evening walk easier for residents.",
    story: "Residents have identified the unlit stretch between the neighborhood and the main road. The committee has requested permission for the lights and gathered two repair estimates. Funding will be released against those agreed items.",
    organization: "Hay Al Amal Residents' Committee", creator: "Nabil Chraibi", sector: "Community",
    image: "/images/projects/community-construction.jpg", imageAlt: "Volunteers working together on a building frame", imageCredit: "Brad Weaver / Pexels",
    goal: 83000, raised: 49800, backers: 112, daysLeft: 25, status: "active", trending: true, boosted: false, publishedAt: "2026-11-25",
    impact: "Path repairs and lighting on a 240-metre route.", milestones: ["Confirm permissions and route", "Order lights and repair materials", "Complete work with local tradespeople", "Share handover with residents"],
  },
  {
    id: 10, title: "Loom repairs at the Fès weaving studio",
    description: "The studio needs replacement parts and a safer workbench so six weavers can keep teaching apprentices.",
    story: "The studio offers paid work and hands-on training in traditional weaving. Two looms need repair, and the current workbench needs to be replaced. The team will publish the repair invoices and schedule for apprentice sessions.",
    organization: "Dar Al-Nasj Studio", creator: "Zahra El Idrissi", sector: "Arts & Culture",
    image: "/images/moroccan-weaver-woman.jpg", imageAlt: "A Moroccan craftswoman weaving a colorful rug", imageCredit: "SONNIE WING / Pexels",
    goal: 52000, raised: 35800, backers: 89, daysLeft: 20, status: "active", trending: false, boosted: true, publishedAt: "2026-11-22",
    impact: "Repair two looms and continue hands-on training.", milestones: ["Order loom parts and workbench", "Repair equipment with local technician", "Resume apprentice sessions", "Share the studio's next work"],
  },
  {
    id: 11, title: "A drinking-water point for Tizi N'Isly",
    description: "A protected spring outlet and storage tank will shorten the daily water walk for nearby households.",
    story: "The village water committee has identified a spring and commissioned a basic site assessment. This campaign covers the tank, pipework and protective enclosure. The committee will oversee maintenance and post a simple monthly inspection record.",
    organization: "Tizi N'Isly Water Committee", creator: "Amina Ouhajji", sector: "Water & Sanitation",
    image: "/images/projects/clean-water-well.jpg", imageAlt: "A person collecting water at a hand pump", imageCredit: "illustrate Digital Ug / Pexels",
    goal: 124000, raised: 79300, backers: 171, daysLeft: 31, status: "active", trending: true, boosted: false, publishedAt: "2026-11-16",
    impact: "A protected water point with a local maintenance plan.", milestones: ["Complete water quality checks", "Order tank and pipework", "Build and test the outlet", "Set up committee inspection rota"],
  },
  {
    id: 12, title: "Tools and bookkeeping for women-run shops",
    description: "A short course and shared equipment fund will help 12 shop owners manage stock and costs.",
    story: "Local shop owners asked for practical support with stock, pricing and simple bookkeeping. The program pairs short workshops with small equipment grants. Participants will decide together how the grant pool is allocated and report what they purchased.",
    organization: "Nissaa Business Circle", creator: "Fatiha Rahmani", sector: "Women's Economic Empowerment",
    image: "/images/projects/women-enterprise.jpg", imageAlt: "A woman working on a business plan at a laptop", imageCredit: "Andrea Piacquadio / Pexels",
    goal: 46000, raised: 28400, backers: 58, daysLeft: 34, status: "active", trending: false, boosted: false, publishedAt: "2026-12-04",
    impact: "Practical workshops and equipment support for 12 shop owners.", milestones: ["Agree workshop dates and trainers", "Run bookkeeping sessions", "Allocate equipment grants", "Share participant-led results"],
  },
  {
    id: 13, title: "First market stall for young makers in Fès",
    description: "Six young makers are raising the stall fee, display tables and packaging for their first shared market.",
    story: "The group makes small-batch leather goods, prints and homewares. A shared stall lets them test demand without taking on a full shop lease. Funding covers the market fee, basic display equipment and reusable packaging.",
    organization: "Fès Young Makers", creator: "Yassine Berrada", sector: "Youth Entrepreneurship",
    image: "/images/fes-street-market.jpg", imageAlt: "A traditional street market in Fès", imageCredit: "Eglos Pixel / Pexels",
    goal: 31500, raised: 31500, backers: 67, daysLeft: 0, status: "successful", trending: false, boosted: false, publishedAt: "2026-12-08",
    impact: "A first shared market stall for six makers.", milestones: ["Confirm market dates", "Build display tables and signage", "Open the shared stall", "Review sales and next steps"],
  },
  {
    id: 14, title: "Roof repairs for the Imintanoute family shelter",
    description: "Local tradespeople will repair a leaking roof and replace two damaged windows before winter.",
    story: "The shelter supports families travelling for appointments and seasonal work. Its roof leaks during heavy rain, and two windows no longer close securely. A local contractor has prepared a scope and estimate for the repairs.",
    organization: "Imintanoute Community Shelter", creator: "Abdelilah Aït Hmad", sector: "Housing & Social Development",
    image: "/images/atlas-kasbah.jpg", imageAlt: "Traditional earthen buildings below the Atlas Mountains", imageCredit: "Othmane Ettalbi / Pexels",
    goal: 91000, raised: 63300, backers: 137, daysLeft: 16, status: "active", trending: true, boosted: false, publishedAt: "2026-11-27",
    impact: "A dry, secure roof and two working windows.", milestones: ["Confirm repair estimate", "Buy roofing and window materials", "Complete repairs with local crew", "Share final invoice and inspection"],
  },
  {
    id: 15, title: "Water testing for village wells near Errachidia",
    description: "A university team needs sample bottles and travel costs to test 30 wells before the summer season.",
    story: "Students and supervisors from a local research group will sample 30 wells and share the results with residents and the relevant local services. The project budget covers testing supplies, transport and a plain-language results sheet in Arabic.",
    organization: "Errachidia Field Research Group", creator: "Dr. Salma El Khatib", sector: "Science & Research",
    image: "/images/projects/research-lab.jpg", imageAlt: "A researcher using a microscope in a laboratory", imageCredit: "Mikhail Nilov / Pexels",
    goal: 68000, raised: 41700, backers: 96, daysLeft: 22, status: "active", trending: false, boosted: false, publishedAt: "2026-12-03",
    impact: "Test results for 30 community wells.", milestones: ["Prepare sampling plan with supervisors", "Buy approved test supplies", "Collect and process 30 samples", "Share results in clear local-language summaries"],
  },
];

export const funders = [
  { name: "Nour El Fassi", amount: 12800, projects: 14, initials: "NE", featured: true },
  { name: "Yassine & Friends", amount: 9400, projects: 11, initials: "YF", featured: false },
  { name: "Leila Amrani", amount: 7800, projects: 9, initials: "LA", featured: false },
  { name: "Mosaic Studio", amount: 6200, projects: 7, initials: "MS", featured: false },
];

const successfulProjects = initialProjects.filter((project) => project.status === "successful");
export const platformStats: { label: string; value: number; suffix?: string }[] = [
  { label: "Projects in this demo", value: initialProjects.length },
  { label: "Backers across campaigns", value: initialProjects.reduce((sum, project) => sum + project.backers, 0) },
  { label: "Causes represented", value: sectors.length },
  { label: "Projects fully funded", value: successfulProjects.length },
];

export const demoUser = {
  name: "Salma Berrada", email: "salma@example.test", city: "Marrakech",
  supported: 8, totalContributions: 3150,
};
