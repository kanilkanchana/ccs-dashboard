<style id="ccs-v2-live-inline">
/* ==========================================================================
   CCS Solutions | Workshop Management (CCS v2) — Shared Stylesheet
   ========================================================================== */

:root {
  --bg: #f3f6fa;
  --panel: #fff;
  --ink: #17263a;
  --muted: #748296;
  --line: #e2e8f0;
  --blue: #1670e9;
  --nav: #14243a;
  --green: #13865e;
  --shadow: 0 3px 13px #182d4610;
  --side: 268px;
}

* {
  box-sizing: border-box;
}

body {
  margin: 0;
  font: 16px/1.55 Inter, Segoe UI, Arial, sans-serif;
  color: var(--ink);
  background: var(--bg);
}

small {
  font-size: 16px;
}

button, input, select, textarea {
  font: inherit;
}

button {
  cursor: pointer;
}

a {
  color: inherit;
  text-decoration: none;
}

button:focus-visible, a:focus-visible, input:focus-visible, select:focus-visible {
  outline: 3px solid #7ab7ff;
  outline-offset: 2px;
}

.layout {
  min-height: 100vh;
}

.sidebar {
  position: fixed;
  inset: 0 auto 0 0;
  width: var(--side);
  background: var(--nav);
  color: #c5d1e1;
  display: flex;
  flex-direction: column;
  z-index: 20;
}

.brand {
  display: flex;
  gap: 11px;
  align-items: center;
  padding: 23px 21px 20px;
  border-bottom: 1px solid #ffffff12;
  color: white;
}

.mark {
  width: 39px;
  height: 39px;
  border-radius: 10px;
  background: #2479ed;
  display: grid;
  place-items: center;
  font-weight: 900;
  font-size: 17px;
  letter-spacing: -1px;
  box-shadow: 0 4px 12px #0b69ec55;
}

.brand b {
  display: block;
  font-size: 18px;
  letter-spacing: .2px;
}

.brand small {
  font-size: 13.5px;
  color: #a1b3c9;
  letter-spacing: 1.4px;
}

.branch {
  margin: 15px 13px 7px;
  padding: 10px 11px;
  background: #ffffff0a;
  border: 1px solid #ffffff15;
  border-radius: 7px;
  display: flex;
  align-items: center;
  gap: 9px;
  font-size: 14.5px;
}

.branch span {
  flex: 1;
}

.nav {
  overflow: auto;
  padding: 3px 11px 15px;
  flex: 1;
  scrollbar-width: thin;
}

.nav-label {
  font-size: 13px;
  font-weight: 800;
  letter-spacing: 1.5px;
  color: #8093ad;
  margin: 17px 11px 5px;
}

.nav a {
  display: flex;
  gap: 11px;
  align-items: center;
  padding: 8px 11px;
  border-radius: 6px;
  font-size: 15px;
  margin: 2px 0;
  white-space: nowrap;
}

.nav a:hover {
  background: #ffffff12;
}

.nav a.active {
  background: #2479ed;
  color: #fff;
  font-weight: 600;
}

.ico {
  width: 18px;
  height: 18px;
  display: inline-block;
  flex-shrink: 0;
  vertical-align: middle;
}

.sidefoot {
  padding: 12px 17px;
  border-top: 1px solid #ffffff15;
  font-size: 14px;
  color: #96a9c1;
  display: flex;
  align-items: center;
  gap: 8px;
}

.online {
  width: 7px;
  height: 7px;
  background: #39d49a;
  border-radius: 50%;
  display: inline-block;
}

.main {
  margin-left: var(--side);
}

.top {
  height: 64px;
  background: var(--panel);
  border-bottom: 1px solid var(--line);
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 27px;
  position: sticky;
  top: 0;
  z-index: 10;
}

.crumb {
  color: var(--muted);
  font-size: 14.5px;
  display: flex;
  align-items: center;
  gap: 9px;
}

.crumb strong {
  color: var(--ink);
  font-weight: 600;
}

.topright, .actions, .inline {
  display: flex;
  align-items: center;
  gap: 9px;
  flex-wrap: wrap;
}

.searchtop {
  background: var(--bg);
  border: 1px solid var(--line);
  border-radius: 7px;
  padding: 7px 10px;
  width: 230px;
  display: flex;
  align-items: center;
  gap: 7px;
  color: var(--muted);
  font-size: 14.5px;
}

.iconbtn {
  background: transparent;
  border: 1px solid var(--line);
  border-radius: 7px;
  padding: 7px;
  color: var(--muted);
  display: grid;
  place-items: center;
}

.avatar {
  width: 33px;
  height: 33px;
  border-radius: 50%;
  display: grid;
  place-items: center;
  background: #e1edff;
  color: #1b65c3;
  font-weight: 700;
}

.user {
  display: flex;
  align-items: center;
  gap: 8px;
  padding-left: 7px;
}

.user b {
  font-size: 14.5px;
  display: block;
}

.user small {
  font-size: 13.5px;
  color: var(--muted);
  display: block;
}

.content {
  padding: 25px 28px 40px;
  max-width: 1700px;
  margin: auto;
}

.heading {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 15px;
  margin-bottom: 20px;
}

.heading h1 {
  font-size: 29px;
  letter-spacing: -.65px;
  margin: 0 0 3px;
  font-weight: 700;
}

.heading p {
  margin: 0;
  color: var(--muted);
  font-size: 15px;
}

.btn {
  border: 1px solid var(--line);
  background: var(--panel);
  color: var(--ink);
  padding: 9px 13px;
  border-radius: 7px;
  font-size: 14.5px;
  font-weight: 600;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 7px;
  white-space: nowrap;
}

.btn:hover {
  filter: brightness(.96);
}

.btn.primary {
  background: var(--blue);
  border-color: var(--blue);
  color: white;
}

.btn.danger {
  color: #bd3546;
}

.btn.small {
  padding: 5px 9px;
  font-size: 14px;
}

.tabs {
  display: flex;
  gap: 24px;
  border-bottom: 1px solid var(--line);
  margin-bottom: 20px;
}

.tabs button {
  border: 0;
  background: none;
  color: var(--muted);
  padding: 9px 3px 12px;
  font-size: 15.5px;
  font-weight: 600;
  border-bottom: 2px solid transparent;
}

.tabs button.active {
  color: var(--blue);
  border-bottom-color: var(--blue);
}

.grid {
  display: grid;
  gap: 15px;
}

.kpis {
  grid-template-columns: repeat(4, minmax(0, 1fr));
  margin-bottom: 16px;
}

.card {
  background: var(--panel);
  border: 1px solid var(--line);
  border-radius: 10px;
  box-shadow: var(--shadow);
  min-width: 0;
}

.kpi {
  padding: 16px 17px;
}

.kpi-top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 7px;
  color: var(--muted);
  font-size: 14.5px;
  font-weight: 600;
}

.metric-icon {
  width: 34px;
  height: 34px;
  border-radius: 8px;
  display: grid;
  place-items: center;
  background: #eaf2ff;
  color: #2274e5;
}

.metric-icon.green {
  background: #e4f6ee;
  color: #158663;
}

.metric-icon.orange {
  background: #fff2de;
  color: #b97016;
}

.metric-icon.purple {
  background: #efe9ff;
  color: #7750c9;
}

.kpi strong {
  font-size: 28px;
  letter-spacing: -.7px;
  display: block;
  margin: 7px 0 3px;
  white-space: nowrap;
}

.kpi small {
  color: var(--muted);
  font-size: 14px;
}

.up {
  color: var(--green);
  font-weight: 600;
}

.split {
  grid-template-columns: minmax(0, 1.75fr) minmax(0, 1fr);
  margin-bottom: 16px;
}

.equal {
  grid-template-columns: repeat(2, minmax(0, 1fr));
  margin-bottom: 16px;
}

.cardhead {
  padding: 16px 17px 11px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
}

.cardhead h2 {
  margin: 0;
  font-size: 17px;
  letter-spacing: -.15px;
}

.cardhead p {
  margin: 3px 0 0;
  color: var(--muted);
  font-size: 14px;
}

.cardbody {
  padding: 8px 17px 17px;
}

.chart {
  width: 100%;
  height: 215px;
  display: block;
  overflow: visible;
}

.chart text {
  font: 13.5px Segoe UI, Arial;
  fill: var(--muted);
}

.legend {
  display: flex;
  gap: 15px;
  align-items: center;
  flex-wrap: wrap;
  font-size: 14px;
  color: var(--muted);
}

.dot {
  width: 9px;
  height: 9px;
  display: inline-block;
  border-radius: 3px;
  margin-right: 6px;
}

.donut-wrap {
  display: flex;
  align-items: center;
  gap: 18px;
  justify-content: center;
  min-height: 200px;
}

.donut {
  width: 145px;
  height: 145px;
  border-radius: 50%;
  display: grid;
  place-items: center;
  flex-shrink: 0;
}

.donut > div {
  width: 108px;
  height: 108px;
  border-radius: 50%;
  background: var(--panel);
  display: grid;
  align-content: center;
  text-align: center;
}

.donut b {
  font-size: 32px;
  line-height: 1.1;
}

.donut small {
  font-size: 13.5px;
  color: var(--muted);
}

.donut-legend {
  flex: 1;
  max-width: 165px;
}

.donut-legend div {
  display: flex;
  align-items: center;
  gap: 3px;
  margin: 9px 0;
  font-size: 14px;
  color: var(--muted);
}

.donut-legend b {
  margin-left: auto;
  color: var(--ink);
}

.tablewrap {
  overflow: auto;
}

.tbl {
  border-collapse: collapse;
  width: 100%;
  white-space: nowrap;
  text-align: left;
  font-size: 14.5px;
}

.tbl th {
  background: var(--bg);
  color: var(--muted);
  font-size: 13.5px;
  text-transform: uppercase;
  letter-spacing: .45px;
  font-weight: 700;
  padding: 11px 15px;
  border-top: 1px solid var(--line);
  border-bottom: 1px solid var(--line);
}

.tbl td {
  padding: 12px 15px;
  border-bottom: 1px solid var(--line);
  vertical-align: middle;
}

.tbl tbody tr:last-child td {
  border-bottom: 0;
}

.tbl tr:hover td {
  background: #7e9dc509;
}

.tbl td b {
  font-weight: 600;
}

.link {
  color: var(--blue);
  font-weight: 600;
  cursor: pointer;
  background: none;
  border: 0;
  padding: 0;
  text-align: left;
  display: inline-block;
}

.sub {
  display: block;
  color: var(--muted);
  font-size: 13.5px;
  margin-top: 2px;
}

.badge {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  border-radius: 5px;
  padding: 3px 8px;
  font-size: 13.5px;
  font-weight: 700;
  white-space: nowrap;
  background: #e9eef5;
  color: #586a81;
}

.badge:before {
  content: '';
  width: 5px;
  height: 5px;
  background: currentColor;
  border-radius: 50%;
}

.badge.blue {
  background: #e4efff;
  color: #1e6bd0;
}

.badge.green {
  background: #e1f6ed;
  color: #147d58;
}

.badge.orange {
  background: #fff1dc;
  color: #a96108;
}

.badge.red {
  background: #ffe7e9;
  color: #bd3748;
}

.badge.purple {
  background: #eee7ff;
  color: #7651c1;
}

.filters {
  display: flex;
  align-items: center;
  gap: 9px;
  padding: 13px 15px;
  flex-wrap: wrap;
}

.filters input, .filters select, .field input, .field select, .field textarea {
  background: var(--panel);
  color: var(--ink);
  border: 1px solid var(--line);
  border-radius: 6px;
  padding: 9px 10px;
  min-width: 0;
}

.filters input {
  min-width: 220px;
}

.filters .spacer {
  flex: 1;
}

.pagination {
  padding: 12px 15px;
  border-top: 1px solid var(--line);
  display: flex;
  justify-content: space-between;
  font-size: 14px;
  color: var(--muted);
  align-items: center;
}

.bar {
  height: 7px;
  background: var(--bg);
  border-radius: 7px;
  overflow: hidden;
}

.bar i {
  display: block;
  height: 100%;
  background: var(--blue);
  border-radius: 7px;
}

.rank {
  display: grid;
  grid-template-columns: 1fr auto;
  gap: 5px 12px;
  margin: 12px 0;
  font-size: 14.5px;
}

.rank .bar {
  grid-column: 1 / -1;
}

.alert {
  padding: 12px;
  border: 1px solid #f1dfb9;
  background: #fff9ec;
  border-radius: 8px;
  display: flex;
  gap: 10px;
  color: #925c10;
  font-size: 14.5px;
  margin: 0 0 12px;
}

.alert b {
  display: block;
  color: #80500b;
}

.alert .btn {
  margin-left: auto;
  align-self: center;
}

.formgrid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 13px;
}

.field {
  display: flex;
  flex-direction: column;
  gap: 5px;
  min-width: 0;
}

.field label {
  font-size: 14.5px;
  font-weight: 600;
  color: var(--muted);
}

.field input, .field select, .field textarea {
  width: 100%;
}

.field textarea {
  min-height: 78px;
  resize: vertical;
}

.field.full {
  grid-column: 1 / -1;
}

.sectiontitle {
  font-size: 16px;
  margin: 0 0 13px;
}

.editor {
  display: grid;
  grid-template-columns: minmax(0, 1.65fr) minmax(0, 1fr);
  gap: 16px;
  align-items: start;
}

.editor .card {
  margin-bottom: 15px;
}

.editor .cardbody {
  padding: 17px;
}

.steps {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
  margin: 0 0 16px;
}

.step {
  padding: 7px 10px;
  border-radius: 6px;
  background: var(--panel);
  border: 1px solid var(--line);
  font-size: 14px;
  color: var(--muted);
}

.step.on {
  background: #e6f0ff;
  border-color: #9dc6fc;
  color: #1665c9;
  font-weight: 700;
}

.lineitem {
  display: grid;
  grid-template-columns: 1.5fr .6fr .8fr auto;
  gap: 6px;
  margin: 7px 0;
}

.lineitem input, .lineitem select {
  width: 100%;
  border: 1px solid var(--line);
  border-radius: 6px;
  padding: 8px;
  background: var(--panel);
  color: var(--ink);
}

.summaryline {
  display: flex;
  justify-content: space-between;
  gap: 10px;
  padding: 8px 0;
  border-bottom: 1px solid var(--line);
  font-size: 14.5px;
}

.summaryline:last-child {
  border: 0;
}

.summaryline.total {
  font-size: 21px;
  font-weight: 700;
}

.empty {
  padding: 40px 15px;
  text-align: center;
  color: var(--muted);
}

dialog {
  border: 1px solid var(--line);
  border-radius: 14px;
  box-shadow: 0 24px 100px #0d1e4660;
  background: var(--panel);
  color: var(--ink);
  width: min(1060px, 96vw);
  padding: 0;
  max-height: 92vh;
  overflow: hidden;
}

dialog.modal-compact {
  width: min(680px, 94vw);
}

dialog::backdrop {
  background: #10223877;
}

.modalhead {
  padding: 18px 20px;
  border-bottom: 1px solid var(--line);
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.modalhead h2 {
  margin: 0;
  font-size: 21px;
}

.modalbody {
  padding: 20px 22px;
  max-height: calc(92vh - 134px);
  overflow-y: auto;
}

.modalbody .tablewrap {
  overflow-x: auto;
}

.modalbody .tbl th,
.modalbody .tbl td {
  padding: 11px 12px;
}

.modalfoot {
  border-top: 1px solid var(--line);
  padding: 14px 20px;
  display: flex;
  justify-content: flex-end;
  gap: 8px;
}

#toast {
  position: fixed;
  bottom: 24px;
  right: 24px;
  background: #18314a;
  color: white;
  border-radius: 8px;
  padding: 12px 20px;
  z-index: 100;
  opacity: 0;
  pointer-events: none;
  transition: opacity .2s;
}

#toast.show {
  opacity: 1;
}

.calendar {
  display: grid;
  grid-template-columns: repeat(7, minmax(0, 1fr));
  border-left: 1px solid var(--line);
  border-top: 1px solid var(--line);
}

.day {
  min-height: 85px;
  padding: 7px;
  border-right: 1px solid var(--line);
  border-bottom: 1px solid var(--line);
  font-size: 14px;
  color: var(--muted);
}

.day.head {
  min-height: auto;
  background: var(--bg);
  font-weight: 700;
}

.event {
  background: #e4efff;
  color: #1768c6;
  border-radius: 4px;
  padding: 4px;
  font-size: 13.5px;
  margin-top: 5px;
  cursor: pointer;
  overflow: hidden;
}

.mini {
  font-size: 14px;
  color: var(--muted);
}

.mobilemenu {
  display: none;
}

.dark {
  --bg: #111c2c;
  --panel: #1b2a40;
  --ink: #e6edf8;
  --muted: #a3b3c9;
  --line: #30415a;
  --nav: #0c1727;
  --shadow: none;
}

.dark .alert {
  background: #3b3020;
  border-color: #755d2f;
  color: #f1cf8b;
}

.dark .alert b {
  color: #f1cf8b;
}

.dark .badge {
  filter: saturate(.8);
}

.dark .step.on {
  color: #1358aa;
}

.dark .event {
  color: #1557a4;
}

@media (max-width: 1100px) {
  :root {
    --side: 220px;
  }
  .content {
    padding: 20px;
  }
  .kpi strong {
    font-size: 24px;
  }
  .donut-wrap {
    gap: 8px;
  }
  .donut {
    width: 115px;
    height: 115px;
  }
  .donut > div {
    width: 84px;
    height: 84px;
  }
  .searchtop {
    width: 150px;
  }
}

@media (max-width: 800px) {
  :root {
    --side: 268px;
  }
  .sidebar {
    transform: translateX(-100%);
    transition: transform .2s;
  }
  .sidebar.open {
    transform: translateX(0);
  }
  .main {
    margin-left: 0;
  }
  .mobilemenu {
    display: grid;
  }
  .top {
    padding: 0 12px;
  }
  .topright {
    gap: 6px;
  }
  .searchtop {
    display: none;
  }
  .user > div:last-child {
    display: none;
  }
  .content {
    padding: 16px 12px;
  }
  .heading {
    flex-wrap: wrap;
  }
  .kpis {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
  .split, .equal, .editor {
    grid-template-columns: 1fr;
  }
  .formgrid {
    grid-template-columns: 1fr;
  }
  .field.full {
    grid-column: auto;
  }
  .calendar {
    min-width: 630px;
  }
  .calendarwrap {
    overflow: auto;
  }
  .filters input {
    min-width: 120px;
    flex: 1;
  }
  .lineitem {
    grid-template-columns: 1.2fr .5fr .7fr auto;
  }
  .tabs {
    gap: 14px;
  }
  .tabs button {
    font-size: 14.5px;
  }
}

@media print {
  .sidebar, .top, .actions, .filters, .pagination, .btn, .tabs, .steps, #toast {
    display: none !important;
  }
  .main {
    margin: 0;
  }
  .content {
    padding: 0;
  }
  .card {
    box-shadow: none;
    break-inside: avoid;
  }
  .editor {
    display: block;
  }
  .heading {
    margin: 0 0 12px;
  }
  .tbl {
    white-space: normal;
  }
  body {
    background: white;
    color: black;
  }
}

/* ==========================================================================
   CCS v2 Theme Overrides & Workspace Layout
   ========================================================================== */

:root {
  --side: 268px;
  --blue: #cf4b0b;
  --accent: #f97316;
  --nav: #111827;
  --bg: #f8f8fa;
  --panel: #fff;
  --line: #e2e3e7;
  --ink: #17191e;
  --muted: #626b7a;
  --shadow: none;
  color-scheme: light;
}

.dark {
  --bg: #0b0b0d;
  --panel: #18181b;
  --ink: #f5f5f6;
  --muted: #a1a1aa;
  --line: #29292e;
  --nav: #111827;
  --blue: #f97316;
  --accent: #fb852b;
  color-scheme: dark;
}

body {
  font-family: Inter, 'Segoe UI', Arial, sans-serif;
  font-size: 16px;
}

.sidebar {
  border-right: 1px solid #20283a;
}

.brand {
  height: 61px;
  padding: 10px 20px;
  gap: 10px;
}

.mark {
  background: transparent;
  box-shadow: none;
  color: #fff;
  width: 36px;
  height: 36px;
}

.mark .ico {
  width: 34px;
  height: 34px;
}

.brand b {
  font-size: 19px;
  letter-spacing: -.4px;
  font-style: italic;
  font-weight: 800;
}

.brand b span {
  color: #ff7b24;
}

.brand small {
  letter-spacing: 0;
  font-size: 14px;
  color: #a5b4ca;
}

.nav {
  padding: 10px 14px;
  scrollbar-width: thin;
}

.navgroup {
  margin: 3px 0 8px;
}

.nav-label {
  display: flex;
  width: 100%;
  align-items: center;
  gap: 9px;
  margin: 0 0 4px;
  padding: 7px 7px;
  border: 0;
  background: none;
  color: #a7b7ce;
  font-size: 13.5px;
  font-weight: 800;
  letter-spacing: .7px;
  text-align: left;
}

.nav-label .ico {
  width: 15px;
  height: 15px;
}

.nav-label span {
  flex: 1;
}

.nav-label i {
  font-style: normal;
  color: #91a0b7;
  font-size: 17px;
}

.nav a {
  padding: 9px 12px 9px 23px;
  gap: 10px;
  color: #cbd5e1;
  font-size: 15.5px;
  border-left: 2px solid transparent;
  border-radius: 8px;
  margin: 2px 0;
}

.nav a.active {
  background: #1e293b;
  border-left-color: #f97316;
  color: #fff;
  font-weight: 600;
}

.nav a.active .ico {
  color: #fb852b;
}

.navgroup.manual-collapse a {
  display: none;
}

.sidefoot {
  padding: 12px 14px !important;
  border-top: 1px solid #263246 !important;
}

.workspace-card {
  padding: 12px;
  border: 1px solid #29394f;
  background: #172133;
  border-radius: 10px;
  display: grid;
  gap: 5px;
  width: 100%;
}

.workspace-card span {
  font-size: 13.5px;
  font-weight: 700;
  color: #9fb1c8;
  letter-spacing: .5px;
}

.workspace-card b {
  font-size: 15.5px;
  color: #fff;
}

.workspace-card small {
  font-size: 14px;
  color: #94a3b8;
}

.workspace-card .online {
  background: #f97316;
  display: inline-block;
  width: 7px;
  height: 7px;
  border-radius: 50%;
  margin-right: 5px;
}

.top {
  height: 61px;
  padding: 0 19px;
  background: var(--bg);
  border-bottom: 1px solid var(--line);
  gap: 12px;
}

.top-left, .topright {
  display: flex;
  align-items: center;
  gap: 13px;
}

.searchtop {
  width: 310px;
  background: var(--panel);
  height: 38px;
  border-radius: 12px;
  font-size: 15.5px;
  text-align: left;
}

.searchtop kbd {
  margin-left: auto;
  font-size: 13.5px;
  border: 1px solid var(--line);
  padding: 1px 5px;
  border-radius: 4px;
  color: var(--muted);
}

.top .iconbtn {
  border: none;
  padding: 8px;
}

.top .user {
  border: 1px solid var(--line);
  background: var(--panel);
  color: var(--ink);
  border-radius: 11px;
  padding: 5px 10px;
  text-align: left;
}

.avatar {
  background: #8a401a;
  color: white;
  width: 29px;
  height: 29px;
  font-size: 14.5px;
}

.branch-top {
  border-radius: 11px;
}

.workspace-strip {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 8px 19px;
  border-bottom: 1px solid var(--line);
  background: var(--panel);
  font-size: 14px;
  color: var(--muted);
}

.workspace-strip span:first-child {
  display: flex;
  align-items: center;
  gap: 6px;
  color: var(--blue);
  font-weight: 650;
}

.workspace-strip .ico {
  width: 14px;
  height: 14px;
}

.content {
  max-width: none;
  padding: 25px 19px 45px;
}

.eyebrow {
  font-size: 14px;
  font-weight: 800;
  letter-spacing: 2px;
  color: var(--blue);
  margin-bottom: 5px;
}

.heading {
  margin-bottom: 24px;
  align-items: center;
}

.heading h1 {
  font-size: 34px;
  line-height: 1.18;
  letter-spacing: -1px;
  font-weight: 800;
}

.heading p {
  font-size: 16px;
  color: var(--muted);
  margin-top: 8px;
}

.btn {
  border-radius: 10px;
  padding: 10px 14px;
  font-size: 15.5px;
  min-height: 37px;
}

.btn.primary {
  background: #c5470c;
  border-color: #c5470c;
  box-shadow: 0 7px 15px #c5470c25;
  color: white;
}

.btn.primary:hover {
  background: #e55a13;
}

.btn.small {
  min-height: 30px;
}

.card {
  border-radius: 14px;
  background: var(--panel);
  box-shadow: none;
}

.cardhead {
  padding: 17px 18px 13px;
}

.cardhead h2 {
  font-size: 16px;
  font-weight: 750;
}

.cardbody {
  padding: 14px 18px 18px;
}

.section-label {
  display: flex;
  justify-content: space-between;
  align-items: end;
  margin: 30px 0 12px;
}

.section-label b {
  font-size: 13.5px;
  letter-spacing: 1.6px;
  text-transform: uppercase;
  color: var(--muted);
}

.section-label p {
  margin: 3px 0 0;
  font-size: 14.5px;
  color: var(--muted);
}

.overview-link {
  padding-bottom: 18px;
  border-bottom: 1px solid var(--line);
}

.metric-grid {
  display: grid;
  grid-template-columns: repeat(var(--n), minmax(0, 1fr));
  gap: 12px;
  margin-bottom: 10px;
}

.kpi {
  padding: 17px 15px;
  min-height: 98px;
  position: relative;
}

.kpi-top {
  font-size: 13.5px;
  text-transform: uppercase;
  letter-spacing: 1.1px;
  font-weight: 800;
  align-items: flex-start;
  padding-right: 34px;
}

.kpi .metric-icon {
  position: absolute;
  top: 15px;
  right: 14px;
  width: 32px;
  height: 32px;
}

.kpi strong {
  font-size: clamp(20px, 1.9vw, 31px);
  font-weight: 800;
  letter-spacing: -.7px;
  margin: 15px 0 0;
  white-space: normal;
  overflow-wrap: anywhere;
}

.dark .kpi strong {
  color: #f6f6f7;
}

.kpi small:empty {
  display: none;
}

.metric-icon {
  border-radius: 9px;
}

.dark .metric-icon {
  background: #172b48;
  color: #5aa2ff;
}

.dark .metric-icon.green {
  background: #123324;
  color: #26d88b;
}

.dark .metric-icon.orange {
  background: #372416;
  color: #ff9a36;
}

.dark .metric-icon.purple {
  background: #2b2441;
  color: #c4a5ff;
}

.dark .metric-icon.red {
  background: #3d1c20;
  color: #ff6a6a;
}

.queue {
  min-height: 100px;
  font-size: 14.5px;
  color: var(--muted);
}

.queue .empty {
  padding: 20px 4px;
}

.overview-lists {
  display: grid;
  gap: 22px;
  margin-top: 24px;
}

.summaryline {
  align-items: center;
  padding: 12px 0;
}

.summaryline .sub {
  font-size: 14.5px;
}

.tbl {
  font-size: 15.5px;
}

.tbl th {
  font-size: 14px;
  padding: 13px 15px;
}

.tbl td {
  padding: 14px 15px;
}

.filters {
  padding: 14px;
}

.filters input, .filters select, .field input, .field select, .field textarea {
  border-radius: 10px;
  padding: 10px 12px;
}

.dark .filters input, .dark .filters select, .dark .field input, .dark .field select, .dark .field textarea {
  background: #18181b;
  border-color: #36363b;
}

.boardfilters {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 12px;
  margin: 30px 0;
}

.boardfilters .filters {
  padding: 0;
  flex: 1;
}

.boardfilters input {
  flex: 1;
  min-width: 180px;
}

.pipeline {
  display: flex;
  gap: 9px;
  overflow-x: auto;
  padding: 10px 0 14px;
  scrollbar-width: thin;
}

.stage-pill {
  white-space: nowrap;
  display: flex;
  align-items: center;
  gap: 8px;
  border: 1px solid var(--line);
  border-radius: 20px;
  background: var(--panel);
  color: var(--ink);
  font-size: 14px;
  padding: 6px 11px;
}

.stage-pill i {
  width: 8px;
  height: 8px;
  border-radius: 50%;
}

.stage-pill b {
  color: var(--muted);
}

.stage-pill.selected {
  border-color: var(--blue);
  color: var(--blue);
}

.kanban {
  display: flex;
  gap: 14px;
  overflow-x: auto;
  align-items: start;
  min-height: calc(100vh - 370px);
  padding: 6px 0 25px;
  scrollbar-width: thin;
  scrollbar-color: #505058 transparent;
}

.lane {
  flex: 0 0 275px;
  min-height: 124px;
  max-height: calc(100vh - 350px);
  overflow-y: auto;
  scrollbar-width: thin;
  background: color-mix(in srgb, var(--panel) 52%, var(--bg));
  border: 1px solid var(--line);
  border-top: 2px solid var(--stage);
  border-radius: 15px;
  padding: 12px;
}

.lanehead {
  font-size: 14px;
  text-transform: uppercase;
  font-weight: 800;
  letter-spacing: .8px;
  color: var(--muted);
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 12px;
}

.lanehead b {
  background: var(--line);
  color: var(--ink);
  border-radius: 30px;
  padding: 2px 7px;
  letter-spacing: 0;
}

.jobtile {
  padding: 14px;
  background: var(--panel);
  border: 1px solid var(--line);
  border-radius: 12px;
  cursor: grab;
  margin-bottom: 8px;
}

.jobtile:hover {
  border-color: var(--blue);
}

.jobtile-top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 17px;
  margin-bottom: 5px;
}

.jobtile-top span {
  color: var(--muted);
}

.jobtile small {
  color: var(--muted);
  font-size: 14px;
  display: block;
  margin: 5px 0 10px;
}

.jobtile-bottom {
  text-align: right;
  border-top: 1px solid var(--line);
  padding-top: 10px;
  color: var(--blue);
  font-weight: 800;
}

.dropempty {
  border: 1px dashed var(--line);
  border-radius: 10px;
  padding: 24px;
  text-align: center;
  color: var(--muted);
  font-size: 14.5px;
}

.lane.drag-over {
  border-color: var(--accent);
  background: color-mix(in srgb, var(--accent) 12%, var(--bg));
}

.payment-filters {
  margin: 34px 0;
}

.payment-total {
  max-width: 300px;
  margin-bottom: 35px;
}

.payment-total strong, .payment-right strong, .dark .payment-total strong {
  color: #1cac57;
}

.payment-list {
  display: grid;
  gap: 9px;
}

.payment-row {
  display: flex;
  align-items: center;
  gap: 15px;
  padding: 17px;
}

.payment-right {
  margin-left: auto;
  display: grid;
  gap: 8px;
  text-align: right;
}

.payment-right strong {
  font-size: 19px;
}

.approval-tabs {
  margin: 30px 0;
}

.settings-tiles {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 12px;
  margin: 30px 0;
}

.setting-tile {
  text-align: left;
  color: var(--ink);
  display: flex;
  align-items: center;
  gap: 13px;
  padding: 17px;
  font: inherit;
  cursor: pointer;
}

.setting-tile b, .setting-tile small {
  display: block;
}

.setting-tile small {
  color: var(--muted);
  font-size: 14.5px;
  margin-top: 4px;
}

.setting-tile:hover {
  border-color: var(--blue);
}

/* Job Card 5-Step Wizard */
.wizard {
  position: fixed;
  inset: 0 0 0 12%;
  z-index: 30;
  background: var(--bg);
  display: flex;
  flex-direction: column;
  box-shadow: -35px 0 100px #0006;
}

.wizard:before {
  content: '';
  position: fixed;
  inset: 0 88% 0 0;
  background: #070a1190;
  backdrop-filter: blur(3px);
  pointer-events: none;
}

.wizardhead {
  background: var(--panel);
  border-bottom: 1px solid var(--line);
  padding: 20px 24px;
}

.wizardtitle {
  display: flex;
  justify-content: space-between;
  gap: 15px;
  align-items: center;
}

.wizardtitle h1 {
  font-size: 29px;
  margin: 0;
  line-height: 1.2;
  letter-spacing: -.7px;
}

.wizardmeta {
  display: flex;
  gap: 10px;
  align-items: center;
}

.wizardmeta > div {
  border: 1px solid var(--line);
  background: color-mix(in srgb, var(--panel) 80%, var(--line));
  padding: 8px 11px;
  border-radius: 12px;
  max-width: 160px;
}

.wizardmeta small, .wizardmeta b {
  display: block;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.wizardmeta small {
  font-size: 13.5px;
  color: var(--muted);
  font-weight: 700;
}

.wizardmeta b {
  font-size: 15.5px;
}

.wizardsteps {
  display: grid;
  grid-template-columns: repeat(5, minmax(0, 1fr));
  gap: 8px;
  margin-top: 20px;
}

.wizard-step {
  border: 1px solid var(--line);
  border-radius: 12px;
  background: transparent;
  color: var(--muted);
  display: flex;
  align-items: center;
  text-align: left;
  gap: 9px;
  padding: 10px;
  font-size: 15.5px;
  font-weight: 700;
}

.wizard-step span {
  display: grid;
  place-items: center;
  border-radius: 50%;
  width: 24px;
  height: 24px;
  font-size: 13.5px;
  background: var(--line);
}

.wizard-step.active {
  background: #f97316;
  border-color: #f97316;
  color: white;
  box-shadow: 0 5px 10px #f9731633;
}

.wizard-step.active span {
  background: #ffffff33;
}

.wizard-step.done {
  color: var(--blue);
}

.wizard #jobform {
  display: flex;
  flex-direction: column;
  flex: 1;
  min-height: 0;
}

.wizardbody {
  padding: 24px;
  overflow: auto;
  flex: 1;
}

.wizard-pane[hidden], .wizardfoot [hidden] {
  display: none !important;
}

.wizard-card {
  padding: 20px;
  min-width: 0;
}

.wizard-card h3 {
  display: flex;
  align-items: center;
  gap: 10px;
  margin: 0 0 19px;
  padding-bottom: 14px;
  border-bottom: 1px solid var(--line);
  font-size: 18px;
}

.wizard-card h3 .ico {
  color: var(--blue);
}

.wizard-card .field {
  margin-bottom: 13px;
}

.wizard-card .field label {
  color: var(--ink);
  font-size: 15.5px;
  font-weight: 500;
}

.wizard-card textarea {
  min-height: 105px;
}

.reservation-field {
  max-width: 560px;
  margin-bottom: 22px;
}

.info-grid {
  display: grid;
  gap: 12px;
  margin: 17px 0 22px;
}

.info-grid small, .info-grid b {
  display: block;
}

.info-grid small {
  font-size: 14px;
  text-transform: uppercase;
  color: var(--muted);
  letter-spacing: .4px;
}

.info-grid b {
  font-size: 15.5px;
  margin-top: 3px;
  font-weight: 500;
}

.vehicle-info {
  grid-template-columns: repeat(2, minmax(0, 1fr));
}

.wizardfoot {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 12px;
  background: var(--panel);
  padding: 15px 24px;
  border-top: 1px solid var(--line);
}

.wizardfoot > div {
  display: flex;
  align-items: center;
  gap: 8px;
}

.wizardfoot > div:nth-child(2) {
  flex-direction: column;
  gap: 3px;
}

.wizardfoot small {
  color: var(--muted);
  font-size: 13.5px;
}

.checkrow {
  display: flex;
  gap: 10px;
  align-items: center;
  padding: 14px 0;
  border-bottom: 1px solid var(--line);
}

input[type=checkbox] {
  accent-color: #f97316;
}

.dark .badge {
  background: #27272d;
  color: #d1d5db;
}

.dark .badge.green {
  background: #123324;
  color: #67e3a6;
}

.dark .badge.orange {
  background: #382511;
  color: #ffc172;
}

.dark .badge.blue {
  background: #142b49;
  color: #8dbdff;
}

.dark .badge.red {
  background: #3a171d;
  color: #ff8f9b;
}

.dark .alert {
  background: #2c2118;
  border-color: #67442a;
}

.link {
  color: var(--blue);
}

.tabs button.active {
  color: var(--blue);
  border-color: var(--blue);
}

@media (max-width: 1250px) {
  .metric-grid[style="--n:6"] {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }
  .wizardmeta > div {
    max-width: 125px;
  }
  .searchtop {
    width: 220px;
  }
}

@media (max-width: 800px) {
  .top {
    padding: 0 10px;
  }
  .searchtop {
    display: flex;
    width: 120px;
  }
  .searchtop kbd, .branch-top, .top .user > div, .top .user > .ico {
    display: none;
  }
  .topright {
    gap: 4px;
  }
  .workspace-strip {
    padding: 8px 12px;
    font-size: 13.5px;
  }
  .content {
    padding: 18px 12px;
  }
  .heading h1 {
    font-size: 29px;
  }
  .metric-grid, .metric-grid[style="--n:6"] {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
  .settings-tiles {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
  .boardfilters {
    flex-wrap: wrap;
  }
  .boardfilters .filters {
    width: 100%;
    flex: auto;
  }
  .wizard {
    inset: 0;
  }
  .wizard:before {
    display: none;
  }
  .wizardhead, .wizardbody, .wizardfoot {
    padding: 12px;
  }
  .wizardtitle {
    align-items: flex-start;
  }
  .wizardmeta > div {
    display: none;
  }
  .wizardsteps {
    gap: 4px;
    overflow-x: auto;
    grid-template-columns: repeat(5, 112px);
    margin-top: 12px;
  }
  .wizard-step {
    font-size: 13.5px;
    padding: 7px;
    gap: 5px;
  }
  .wizardtitle h1 {
    font-size: 24px;
  }
  .wizardfoot {
    gap: 6px;
  }
  .wizardfoot .btn {
    padding: 8px;
    font-size: 14px;
  }
  .wizardfoot small {
    display: none;
  }
  .wizard-card {
    padding: 14px;
  }
  .payment-row {
    flex-wrap: wrap;
  }
  .payment-right {
    width: 100%;
    margin: 0;
  }
  .setting-tile {
    padding: 12px;
    align-items: flex-start;
  }
  .setting-tile small {
    font-size: 14px;
  }
  .wizard .lineitem {
    grid-template-columns: 1.3fr .5fr .65fr auto;
  }
}

@media print {
  .wizard {
    position: static;
    display: block;
    box-shadow: none;
  }
  .wizard:before, .wizardfoot, .wizardsteps, .workspace-strip {
    display: none;
  }
  .wizard-pane[hidden] {
    display: block !important;
  }
  .wizardbody {
    overflow: visible;
  }
  .wizard-card {
    break-inside: avoid;
  }
}

/* ==========================================================================
   Barcode & Battery Module Serial / Sealed Pack Tracking
   ========================================================================== */

.barcode-row {
  display: flex;
  gap: 8px;
  align-items: center;
}

.barcode-row input {
  flex: 1;
}

.battery-toggle {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  padding: 12px 14px;
  border-radius: 10px;
  border: 1px solid var(--line);
  background: var(--bg);
  cursor: pointer;
  margin-top: 12px;
}

.battery-toggle input {
  margin-top: 3px;
  width: auto !important;
}

.battery-toggle b {
  display: block;
  font-size: 15.5px;
  color: var(--ink);
}

.battery-toggle small {
  display: block;
  font-size: 14px;
  color: var(--muted);
  margin-top: 2px;
}

.battery-box {
  margin-top: 12px;
  padding: 14px;
  border: 1px solid #f9731655;
  background: color-mix(in srgb, var(--panel) 84%, #f97316);
  border-radius: 12px;
}

.battery-box-head {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
  margin-bottom: 8px;
  flex-wrap: wrap;
}

.battery-box-head b {
  font-size: 15.5px;
  color: var(--ink);
}

.battery-pill {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 2px 8px;
  border-radius: 999px;
  font-size: 13.5px;
  font-weight: 700;
  background: #372416;
  color: #ff9a36;
  border: 1px solid #f9731644;
  margin-left: 6px;
}

.battery-unit-list {
  display: grid;
  gap: 8px;
  margin: 10px 0;
}

.battery-unit-row {
  display: grid;
  grid-template-columns: 1.45fr .85fr auto;
  gap: 8px;
  align-items: center;
}

.battery-sealed-box {
  margin-top: 12px;
  padding-top: 12px;
  border-top: 1px dashed var(--line);
  display: grid;
  grid-template-columns: 1fr 140px;
  gap: 12px;
  align-items: center;
}

.job-battery-panel {
  grid-column: 1 / -1;
  margin-top: 6px;
  padding: 12px 14px;
  border-radius: 10px;
  border: 1px solid #f9731655;
  background: color-mix(in srgb, var(--panel) 90%, #f97316);
}

.job-battery-title {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 8px;
  margin-bottom: 10px;
  font-size: 14.5px;
  font-weight: 700;
  color: var(--accent);
  flex-wrap: wrap;
}

.job-battery-unit {
  display: grid;
  grid-template-columns: auto 1.35fr 1.15fr .85fr;
  gap: 8px;
  align-items: end;
  padding: 8px 0;
  border-top: 1px solid var(--line);
}

.job-battery-unit:first-of-type {
  border-top: 0;
  padding-top: 0;
}

.job-battery-unit.no-sealed-input {
  grid-template-columns: auto 1.6fr .9fr;
}

.unit-tag {
  font-size: 14px;
  font-weight: 800;
  color: var(--muted);
  padding: 9px 8px;
  background: var(--bg);
  border: 1px solid var(--line);
  border-radius: 8px;
  white-space: nowrap;
}

.job-battery-unit label {
  display: block;
  font-size: 13.5px;
  font-weight: 600;
  color: var(--muted);
  margin-bottom: 4px;
}

.scan-bar {
  display: flex;
  gap: 8px;
  align-items: center;
  margin-bottom: 14px;
  padding: 10px 12px;
  border: 1px dashed var(--line);
  border-radius: 10px;
  background: var(--bg);
}

.scan-bar input {
  flex: 1;
  border: 1px solid var(--line);
  border-radius: 8px;
  padding: 8px 10px;
  background: var(--panel);
  color: var(--ink);
  font-size: 15px;
}

.code-tag {
  font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
  font-size: 14px;
  padding: 2px 6px;
  border-radius: 5px;
  background: var(--bg);
  border: 1px solid var(--line);
  color: var(--ink);
}

@media (max-width: 800px) {
  .battery-unit-row, .job-battery-unit, .job-battery-unit.no-sealed-input {
    grid-template-columns: 1fr;
  }
  .battery-sealed-box {
    grid-template-columns: 1fr;
  }
}


/* ==========================================================================
   POS Item Invoice, Vehicle Count Pills & Condition Badges
   ========================================================================== */

.pos-layout {
  display: grid;
  grid-template-columns: minmax(0, 1.65fr) minmax(330px, 1fr);
  gap: 16px;
  align-items: start;
}

.pos-left {
  display: grid;
  gap: 16px;
  min-width: 0;
}

.pos-sticky {
  position: sticky;
  top: 80px;
}

.pos-mode-tabs {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 8px;
  margin-bottom: 14px;
}

.pos-mode-btn {
  border: 1px solid var(--line);
  background: var(--bg);
  color: var(--ink);
  padding: 10px 14px;
  border-radius: 9px;
  font-size: 15.5px;
  font-weight: 700;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  transition: all .15s;
}

.pos-mode-btn:hover {
  border-color: var(--blue);
}

.pos-mode-btn.active {
  background: var(--blue);
  border-color: var(--blue);
  color: #fff;
}

.pos-cust-summary {
  margin-top: 10px;
  padding: 10px 12px;
  border-radius: 8px;
  border: 1px solid var(--line);
  background: var(--bg);
  display: flex;
  flex-wrap: wrap;
  gap: 14px;
  font-size: 14.5px;
  color: var(--muted);
}

.pos-cust-summary b {
  color: var(--ink);
}

.pos-catalog-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(215px, 1fr));
  gap: 10px;
  margin-top: 12px;
  max-height: 360px;
  overflow-y: auto;
  padding-right: 2px;
}

.pos-item-card {
  border: 1px solid var(--line);
  border-radius: 10px;
  padding: 12px;
  background: var(--bg);
  color: var(--ink);
  text-align: left;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  gap: 8px;
  transition: border-color .15s, transform .1s;
}

.pos-item-card:hover:not(:disabled) {
  border-color: var(--blue);
  transform: translateY(-1px);
}

.pos-item-card:disabled {
  opacity: .5;
  cursor: not-allowed;
}

.pos-item-top {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 6px;
}

.pos-item-top b {
  font-size: 15.5px;
  line-height: 1.3;
}

.pos-item-meta {
  display: flex;
  flex-wrap: wrap;
  gap: 5px;
  align-items: center;
  font-size: 14px;
  color: var(--muted);
}

.pos-item-foot {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-top: 7px;
  border-top: 1px solid var(--line);
  font-size: 14.5px;
}

.pos-item-foot strong {
  color: var(--blue);
  font-size: 15.5px;
}

.pos-cart-list {
  display: grid;
  gap: 10px;
}

.pos-cart-item {
  border: 1px solid var(--line);
  border-radius: 10px;
  padding: 12px;
  background: var(--bg);
}

.pos-cart-row {
  display: grid;
  grid-template-columns: minmax(0, 1.5fr) auto minmax(95px, .65fr) auto;
  gap: 10px;
  align-items: center;
}

.qty-stepper {
  display: inline-flex;
  align-items: center;
  border: 1px solid var(--line);
  border-radius: 7px;
  background: var(--panel);
  overflow: hidden;
}

.qty-stepper button {
  border: 0;
  background: transparent;
  color: var(--ink);
  width: 28px;
  height: 30px;
  font-weight: 700;
  display: grid;
  place-items: center;
}

.qty-stepper button:hover {
  background: var(--line);
}

.qty-stepper input {
  width: 44px;
  border: 0;
  border-left: 1px solid var(--line);
  border-right: 1px solid var(--line);
  background: transparent;
  color: var(--ink);
  text-align: center;
  padding: 4px 2px;
  font-weight: 600;
}

.pos-line-total {
  font-weight: 700;
  font-size: 15.5px;
  text-align: right;
  white-space: nowrap;
}

.pos-loan-box {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  padding: 11px 12px;
  border-radius: 10px;
  border: 1px solid var(--line);
  background: var(--bg);
  cursor: pointer;
  margin: 12px 0;
  transition: border-color .15s;
}

.pos-loan-box.checked {
  border-color: #f9731688;
  background: color-mix(in srgb, var(--panel) 86%, #f97316);
}

.pos-loan-box input[type="checkbox"] {
  margin-top: 3px;
  width: 16px;
  height: 16px;
}

.pos-loan-box b {
  display: block;
  font-size: 15.5px;
  color: var(--ink);
}

.pos-loan-box small {
  display: block;
  font-size: 14px;
  color: var(--muted);
  margin-top: 2px;
}

.pos-loan-extra {
  padding: 10px 12px;
  border-radius: 8px;
  border: 1px dashed #f9731677;
  background: var(--bg);
  margin-bottom: 12px;
}

.pos-actions {
  display: grid;
  grid-template-columns: 1fr;
  gap: 8px;
  margin-top: 14px;
}

.pos-actions-row {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 8px;
}

.btn:disabled {
  opacity: .45;
  cursor: not-allowed;
  pointer-events: none;
}

.veh-count-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 4px 10px;
  border-radius: 999px;
  border: 1px solid var(--line);
  background: var(--bg);
  color: var(--ink);
  font-size: 14px;
  font-weight: 700;
  transition: border-color .15s, color .15s;
}

.veh-count-pill:hover {
  border-color: var(--blue);
  color: var(--blue);
}

.receipt-box {
  border: 1px solid var(--line);
  border-radius: 10px;
  padding: 18px;
  background: var(--bg);
}

.receipt-head {
  text-align: center;
  border-bottom: 1px dashed var(--line);
  padding-bottom: 12px;
  margin-bottom: 12px;
}

.receipt-head h3 {
  margin: 0 0 4px;
  font-size: 19px;
}

@media (max-width: 1024px) {
  .pos-layout {
    grid-template-columns: 1fr;
  }
  .pos-sticky {
    position: static;
  }
}

@media (max-width: 650px) {
  .pos-cart-row {
    grid-template-columns: 1fr auto;
  }
  .pos-mode-tabs {
    grid-template-columns: 1fr;
  }
}


/* ==========================================================================
   Logout Button & Credit / Customer Sales Ledger (credit-sales.html)
   ========================================================================== */

.btn.logout-btn {
  border-color: #ef444455;
  color: #f87171;
  background: #ef444412;
}

.btn.logout-btn:hover {
  border-color: #ef4444;
  background: #ef444424;
  color: #fecaca;
}

.cs-step-bar {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 10px;
  margin-bottom: 16px;
}

.cs-step-tab {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  padding: 11px 15px;
  border-radius: 11px;
  border: 1px solid var(--line);
  background: var(--panel);
  color: var(--ink);
  font-size: 14.5px;
  font-weight: 700;
  cursor: pointer;
  text-align: left;
  transition: border-color .15s, background .15s, transform .1s;
}

.cs-step-tab:hover {
  border-color: var(--blue);
  background: #3b82f612;
}

.cs-step-tab.active {
  border-color: #3b82f6;
  background: linear-gradient(180deg, #1d4ed826, #0f172a99);
  box-shadow: 0 0 0 1px #3b82f655 inset;
}

.cs-step-left {
  display: inline-flex;
  align-items: center;
  gap: 9px;
}

.cs-step-num {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-width: 28px;
  height: 24px;
  padding: 0 7px;
  border-radius: 6px;
  background: #ffffff14;
  color: #cbd5e1;
  font-size: 13px;
  font-weight: 800;
}

.cs-step-tab.active .cs-step-num {
  background: #3b82f6;
  color: #fff;
}

.cs-step-arrow {
  color: var(--muted);
  font-size: 14px;
}

.cs-header-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 14px;
  flex-wrap: wrap;
  margin-bottom: 14px;
}

.cs-gold-title {
  margin: 0;
  font-size: 28px;
  font-weight: 800;
  color: #facc15;
  letter-spacing: -.3px;
}

.cs-green-title {
  margin: 0;
  font-size: 23px;
  font-weight: 800;
  color: #4ade80;
  letter-spacing: -.2px;
}

.cs-teal-btn {
  background: #134e4a;
  border-color: #2dd4bf55;
  color: #99f6e4;
}

.cs-teal-btn:hover {
  background: #115e59;
  border-color: #2dd4bf;
  color: #fff;
}

.cs-sky-btn {
  background: #bae6fd;
  border-color: #7dd3fc;
  color: #0c4a6e;
  font-weight: 700;
}

.cs-sky-btn:hover {
  background: #7dd3fc;
  color: #082f49;
}

.cs-search-row {
  display: grid;
  grid-template-columns: 1fr auto auto;
  gap: 10px;
  align-items: center;
}

.cs-search-row input {
  width: 100%;
  min-height: 42px;
  padding: 9px 14px;
  border-radius: 9px;
  border: 1px solid var(--line);
  background: var(--bg);
  color: var(--ink);
  font-size: 14.5px;
}

.cs-sales-topbar {
  padding: 18px 20px;
  border: 1px solid var(--line);
  border-radius: 14px;
  background: var(--panel);
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 16px;
  flex-wrap: wrap;
  margin-bottom: 14px;
}

.cs-filter-controls {
  display: flex;
  align-items: flex-end;
  gap: 9px;
  flex-wrap: wrap;
}

.cs-date-group {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.cs-date-group label {
  font-size: 13.5px;
  color: var(--muted);
  font-weight: 600;
}

.cs-date-group input[type="date"] {
  min-height: 39px;
  padding: 7px 12px;
  border-radius: 8px;
  border: 1px solid var(--line);
  background: var(--bg);
  color: var(--ink);
  font-size: 14px;
}

.cs-notes {
  margin: 0 0 16px;
  display: flex;
  flex-direction: column;
  gap: 6px;
  color: var(--muted);
  font-size: 14.5px;
}

.cs-kpi-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 14px;
  margin-bottom: 16px;
}

.cs-kpi-card {
  padding: 18px 20px;
  border-radius: 14px;
  border: 1px solid var(--line);
  background: var(--panel);
}

.cs-kpi-card .cs-kpi-label {
  font-size: 14.5px;
  color: var(--ink);
  font-weight: 600;
  margin-bottom: 8px;
}

.cs-kpi-card .cs-kpi-val {
  font-size: 28px;
  font-weight: 800;
  color: #4ade80;
  margin-bottom: 6px;
}

.cs-kpi-card .cs-kpi-sub {
  font-size: 13.5px;
  color: var(--muted);
}

.cs-section-card {
  border: 1px solid var(--line);
  border-radius: 14px;
  background: var(--panel);
  padding: 18px 20px;
  margin-bottom: 16px;
}

.cs-section-card .cs-section-sub {
  margin: 6px 0 14px;
  color: var(--muted);
  font-size: 14px;
}

.cs-empty-cell {
  text-align: center;
  padding: 24px 14px !important;
  color: var(--muted);
  font-size: 14.5px;
}

@media (max-width: 900px) {
  .cs-step-bar,
  .cs-kpi-grid {
    grid-template-columns: 1fr;
  }
  .cs-search-row {
    grid-template-columns: 1fr;
  }
}


/* ==========================================================================
   Feature Updates: Timeline, Parts/Labour Grid, Searchable Dropdowns,
   Stock Right Panel & Chart, Low Stock Alert, RBAC
   ========================================================================== */

/* Job Card Top Workshop Status & 9-Stage Progress Timeline */
.jc-top-status-bar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 14px;
  flex-wrap: wrap;
  padding: 12px 16px;
  margin-bottom: 12px;
  border-radius: 12px;
  border: 1px solid var(--line);
  background: var(--bg);
}
.jc-top-status-control {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}
.jc-top-status-control label {
  font-size: 13px;
  font-weight: 700;
  color: var(--muted);
  text-transform: uppercase;
  letter-spacing: .4px;
}
.jc-top-status-control select {
  min-width: 170px;
  padding: 7px 12px;
  border-radius: 8px;
  border: 1px solid var(--line);
  background: var(--panel);
  color: var(--ink);
  font-weight: 600;
  font-size: 14px;
}

.jc-timeline {
  display: grid;
  grid-template-columns: repeat(9, minmax(0, 1fr));
  gap: 6px;
  margin-bottom: 14px;
  padding: 12px;
  border-radius: 12px;
  border: 1px solid var(--line);
  background: var(--bg);
  overflow-x: auto;
}
.jc-stage {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 6px;
  padding: 8px 6px;
  border-radius: 9px;
  border: 1px solid transparent;
  background: transparent;
  color: var(--muted);
  font-size: 12px;
  font-weight: 600;
  text-align: center;
  cursor: pointer;
  transition: all .15s ease;
}
.jc-stage:hover {
  background: var(--panel);
  border-color: var(--line);
  color: var(--ink);
}
.jc-stage-dot {
  width: 26px;
  height: 26px;
  border-radius: 50%;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 11.5px;
  font-weight: 800;
  border: 2px solid var(--line);
  background: var(--panel);
  color: var(--muted);
}
.jc-stage.done {
  color: #4ade80;
}
.jc-stage.done .jc-stage-dot {
  border-color: #22c55e;
  background: #22c55e22;
  color: #4ade80;
}
.jc-stage.active {
  background: #3b82f618;
  border-color: #3b82f666;
  color: var(--ink);
}
.jc-stage.active .jc-stage-dot {
  border-color: #3b82f6;
  background: #3b82f6;
  color: #fff;
  box-shadow: 0 0 0 3px #3b82f633;
}
.jc-stage.cancelled.active {
  background: #ef444418;
  border-color: #ef444466;
  color: #fca5a5;
}
.jc-stage.cancelled.active .jc-stage-dot {
  border-color: #ef4444;
  background: #ef4444;
  color: #fff;
  box-shadow: 0 0 0 3px #ef444433;
}
@media (max-width: 1100px) {
  .jc-timeline {
    grid-template-columns: repeat(9, minmax(92px, 1fr));
  }
}

/* Parts & Materials / Labour Details 5-Column Rows */
.jc-parts-grid,
.jc-labour-grid {
  display: grid;
  gap: 8px;
  align-items: center;
}
.jc-parts-grid {
  grid-template-columns: 2.2fr 1.1fr 0.75fr 1fr 1.05fr 36px;
}
.jc-labour-grid {
  grid-template-columns: 2fr 1.3fr 0.75fr 1fr 1.05fr 36px;
}
.jc-grid-head {
  font-size: 12px;
  font-weight: 700;
  color: var(--muted);
  text-transform: uppercase;
  letter-spacing: .3px;
  padding: 4px 2px 8px;
  border-bottom: 1px solid var(--line);
  margin-bottom: 8px;
}
.jc-entry-row {
  padding: 10px 0;
  border-bottom: 1px solid var(--line);
}
.jc-entry-row:last-child {
  border-bottom: none;
}
.jc-entry-row input,
.jc-entry-row select {
  width: 100%;
  min-width: 0;
}
.jc-line-total {
  font-weight: 700;
  font-size: 14px;
  color: var(--ink);
  text-align: right;
  white-space: nowrap;
  padding: 8px 10px;
  border-radius: 8px;
  background: var(--bg);
  border: 1px solid var(--line);
}
.jc-entry-row .job-battery-panel {
  grid-column: 1 / -1;
  margin-top: 8px;
}
@media (max-width: 860px) {
  .jc-grid-head { display: none; }
  .jc-parts-grid,
  .jc-labour-grid {
    grid-template-columns: 1fr 1fr;
  }
  .jc-parts-grid > :first-child,
  .jc-labour-grid > :first-child {
    grid-column: 1 / -1;
  }
}

/* Inspection Checklist Grid */
.checklist-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 8px 14px;
}
@media (max-width: 720px) {
  .checklist-grid {
    grid-template-columns: 1fr;
  }
}

/* Searchable Dropdown (POS Customer Search & Vehicle Model Search) */
.search-dropdown {
  position: relative;
}
.search-dropdown-input-wrap {
  position: relative;
  display: flex;
  align-items: center;
}
.search-dropdown-input-wrap input {
  width: 100%;
  padding-right: 36px;
}
.search-dropdown-clear {
  position: absolute;
  right: 8px;
  background: none;
  border: none;
  color: var(--muted);
  cursor: pointer;
  padding: 4px;
  display: inline-flex;
  align-items: center;
}
.search-dropdown-menu {
  position: absolute;
  top: calc(100% + 4px);
  left: 0;
  right: 0;
  z-index: 60;
  max-height: 260px;
  overflow-y: auto;
  border-radius: 10px;
  border: 1px solid var(--line);
  background: var(--panel);
  box-shadow: 0 14px 30px rgba(0, 0, 0, .35);
}
.search-dropdown-menu[hidden] {
  display: none;
}
.search-dropdown-item {
  display: flex;
  flex-direction: column;
  gap: 2px;
  width: 100%;
  text-align: left;
  padding: 9px 12px;
  border: none;
  border-bottom: 1px solid var(--line);
  background: transparent;
  color: var(--ink);
  cursor: pointer;
  font-size: 14px;
}
.search-dropdown-item:last-child {
  border-bottom: none;
}
.search-dropdown-item:hover,
.search-dropdown-item.selected {
  background: #3b82f620;
}
.search-dropdown-item small {
  color: var(--muted);
  font-size: 12.5px;
}
.search-dropdown-empty {
  padding: 12px;
  color: var(--muted);
  font-size: 13.5px;
  text-align: center;
}

/* Stock Split Layout (Table + Chart Left, Details Right Panel) */
.stock-split {
  display: grid;
  grid-template-columns: minmax(0, 1.75fr) minmax(300px, 1fr);
  gap: 16px;
  align-items: start;
}
.stock-left {
  display: flex;
  flex-direction: column;
  gap: 16px;
  min-width: 0;
}
.stock-detail-panel {
  position: sticky;
  top: 16px;
}
.stock-detail-list {
  display: grid;
  gap: 8px;
}
.stock-detail-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 12px;
  padding: 8px 10px;
  border-radius: 8px;
  background: var(--bg);
  border: 1px solid var(--line);
  font-size: 13.5px;
}
.stock-detail-row span {
  color: var(--muted);
}
.stock-detail-row b {
  color: var(--ink);
  text-align: right;
}
tr.row-selected {
  background: #3b82f618 !important;
}
tr.row-clickable {
  cursor: pointer;
}
tr.row-clickable:hover {
  background: #ffffff08;
}
@media (max-width: 1080px) {
  .stock-split {
    grid-template-columns: 1fr;
  }
  .stock-detail-panel {
    position: static;
  }
}

/* Stock Bar Chart */
.stock-chart-wrap {
  width: 100%;
  overflow-x: auto;
}
.stock-chart-wrap svg.chart {
  min-width: 520px;
}

/* Low Stock Notification Banner on Overview */
.low-stock-panel {
  border-color: #f9731666 !important;
  background: linear-gradient(180deg, #f9731610, var(--panel));
  margin-bottom: 18px;
}
.low-stock-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 4px 10px;
  border-radius: 999px;
  background: #f9731626;
  color: #fb923c;
  font-size: 12.5px;
  font-weight: 700;
}

html[data-ccs-theme="dark"], html[data-ccs-theme="default"], html[data-ccs-theme="default2"] { color-scheme: dark; }
html[data-ccs-theme="light"] {
  --bg: #f3f5f8; --panel: #ffffff; --panel-2: #f8fafc; --line: #cbd5e1;
  --ink: #0f172a; --muted: #475569; --accent: #ea580c; color-scheme: light;
}
body { background: var(--bg) !important; color: var(--ink) !important; margin: 0; }
.wrap { display: flex; min-height: 100dvh; width: 100%; }
.wrap > main { flex: 1; min-width: 0; padding: 20px 24px !important; background: var(--bg) !important; max-width: none !important; margin: 0 !important; }
.wrap > aside.ccs-sidebar {
  width: 248px !important; flex-shrink: 0; background: var(--panel) !important;
  border-right: 1px solid var(--line) !important; height: 100dvh; position: sticky; top: 0;
  display: flex; flex-direction: column; overflow: hidden; padding: 0 !important;
}
.ccs-sidebar-brand { padding: 18px 16px 14px; border-bottom: 1px solid var(--line); display: flex; align-items: center; justify-content: space-between; }
.ccs-brand-shell { display: flex; align-items: center; gap: 10px; }
.ccs-brand-logo img { width: 38px !important; height: 38px !important; object-fit: contain !important; border-radius: 9px !important; display: block; }
.ccs-brand-copy strong { display: block; font-size: 15px; font-weight: 800; color: var(--ink) !important; }
.ccs-brand-copy small { display: block; font-size: 11px; color: var(--muted) !important; }
.ccs-sidebar-content { flex: 1; min-height: 0; display: flex; flex-direction: column; padding: 12px; overflow: hidden; }
.v69-sidebar-nav { flex: 1; overflow-y: auto; overflow-x: hidden; }
.v69-nav-section { margin-bottom: 12px; }
.v69-nav-section h2 { margin: 0 0 6px; padding: 0 8px; font-size: 11px; font-weight: 700; letter-spacing: .7px; text-transform: uppercase; color: var(--muted) !important; }
.ccs-sidebar a.v69-nav-link {
  display: flex !important; align-items: center; gap: 10px; padding: 8px 10px; border-radius: 9px;
  color: var(--muted) !important; font-size: 13.5px; font-weight: 600; text-decoration: none;
}
.ccs-sidebar a.v69-nav-link:hover { background: rgba(255,255,255,.04) !important; color: var(--ink) !important; }
.ccs-sidebar a.v69-nav-link.active, .ccs-sidebar a.v69-nav-link[aria-current="page"] {
  background: rgba(249, 115, 22, 0.14) !important; color: var(--accent) !important; box-shadow: inset 3px 0 0 var(--accent);
}
.ccs-nav-icon { width: 17px; height: 17px; stroke: currentColor; fill: none; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }
.website-request-pending, #staffNotificationCount { margin-left: auto; background: var(--accent); color: #fff; font-size: 11px; font-weight: 700; padding: 1px 6px; border-radius: 999px; }
.website-request-pending:empty, #staffNotificationCount:empty { display: none; }
.ccs-sidebar-profile { display: flex; align-items: center; gap: 9px; padding: 10px; margin-top: 8px; border-radius: 10px; background: var(--bg) !important; border: 1px solid var(--line) !important; }
.ccs-profile-avatar { width: 34px; height: 34px; border-radius: 50%; display: grid; place-items: center; background: rgba(249, 115, 22, 0.18) !important; color: var(--accent) !important; font-weight: 800; flex-shrink: 0; }
.ccs-sidebar-profile > div { flex: 1; min-width: 0; }
.ccs-sidebar-profile strong { display: block; font-size: 12.5px; color: var(--ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.ccs-sidebar-profile small { display: block; font-size: 11px; color: var(--muted); }
.ccs-sidebar-profile button { background: none !important; border: none !important; color: var(--muted) !important; cursor: pointer; padding: 6px; }
.ccs-sidebar-toggle { display: none; }

.v2-toolbar {
  display: flex !important; flex-direction: row !important; align-items: center !important; justify-content: space-between !important;
  gap: 12px !important; flex-wrap: wrap !important; padding: 10px 16px !important; margin-bottom: 18px !important;
  background: var(--panel) !important; border: 1px solid var(--line) !important; border-radius: 12px !important;
}
.v2-toolbar-left { display: flex !important; align-items: center !important; gap: 10px !important; }
.v2-toolbar-right { display: flex !important; align-items: center !important; gap: 8px !important; flex-wrap: wrap !important; }
.v2-toolbar-right form, .v2-toolbar-right details, .v2-toolbar-right button { width: auto !important; margin: 0 !important; }
.ccs-clock-bar { font-size: 12.5px; color: var(--muted); font-variant-numeric: tabular-nums; padding: 0 6px; }
.v2-icon-drop { position: relative !important; }
.v2-icon-drop > summary {
  list-style: none !important; display: inline-flex !important; align-items: center !important; gap: 6px !important;
  min-height: 36px !important; padding: 6px 11px !important; border-radius: 8px !important;
  border: 1px solid var(--line) !important; background: var(--bg) !important; color: var(--ink) !important;
  font-size: 13px !important; font-weight: 600 !important; cursor: pointer !important;
}
.v2-icon-drop > summary::-webkit-details-marker { display: none !important; }
.v2-icon-drop[open] > .v2-drop-menu {
  position: absolute !important; right: 0 !important; top: calc(100% + 6px) !important; z-index: 95 !important;
  min-width: 220px !important; padding: 10px !important; border-radius: 10px !important;
  border: 1px solid var(--line) !important; background: var(--panel) !important; box-shadow: 0 14px 30px rgba(0,0,0,.4) !important;
}
.v2-drop-menu select { width: 100% !important; margin-bottom: 8px !important; }

.card, .directory-panel, .jobs-list, .job-side, .v69-job-card, .settings-nav, .settings-main .card,
.ledger-card, .credit-card, .finance-table-card, .finance-shortcut, .battery-panel, .pos-panel,
.pos-catalog, .pos-summary, .warranty-card, .claim-card, .claim-panel, dialog {
  background: var(--panel) !important; border: 1px solid var(--line) !important; color: var(--ink) !important; border-radius: 14px !important;
}
table th, .directory-table th, .jobs-table th, .ledger-table th, .finance-records th {
  background: var(--bg) !important; color: var(--muted) !important; border-bottom: 1px solid var(--line) !important;
}
table td, .directory-table td, .jobs-table td, .ledger-table td, .finance-records td {
  border-bottom: 1px solid var(--line) !important; color: var(--ink) !important;
}
input:not([type="checkbox"]):not([type="radio"]), select, textarea {
  background: var(--bg) !important; color: var(--ink) !important; border: 1px solid var(--line) !important; border-radius: 8px !important; padding: 9px 12px;
}
main button, main .btn, main input[type="submit"], .ccs-pos .pos-primary {
  background: var(--accent) !important; color: #fff !important; border: 1px solid transparent !important; border-radius: 8px !important; font-weight: 700 !important; min-height: 38px; padding: 8px 14px; cursor: pointer;
}
main .btn.secondary, main button.secondary, .ccs-pos .pos-action, .ccs-pos .pos-small {
  background: var(--bg) !important; color: var(--ink) !important; border: 1px solid var(--line) !important;
}
#jobStageTabs, .jobs-tabs, .v96-stage-pills, .v96-pipeline, .v96-stage-bar { display: none !important; }

/* Searchable dropdowns */
.search-dropdown { position: relative; }
.search-dropdown-menu {
  position: absolute; top: calc(100% + 4px); left: 0; right: 0; z-index: 95;
  max-height: 240px; overflow-y: auto; border-radius: 10px;
  border: 1px solid var(--line); background: var(--panel); box-shadow: 0 14px 30px rgba(0,0,0,.4);
}
.search-dropdown-menu[hidden] { display: none !important; }
.search-dropdown-item {
  display: block; width: 100%; text-align: left; padding: 9px 12px;
  border: none !important; border-bottom: 1px solid var(--line) !important;
  background: transparent !important; color: var(--ink) !important; border-radius: 0 !important; cursor: pointer;
}
.search-dropdown-item:hover { background: rgba(249, 115, 22, 0.14) !important; }
.search-dropdown-item small { display: block; color: var(--muted); font-weight: 400; }

@media (max-width: 960px) {
  .wrap { flex-direction: column; }
  .wrap > aside.ccs-sidebar { width: 100% !important; height: auto; position: relative; }
  .ccs-sidebar-toggle { display: inline-flex !important; }
  .ccs-sidebar-content { display: none; }
  .ccs-sidebar[data-open="true"] .ccs-sidebar-content { display: flex; }
}
body.ccs-touch-mode button, body.ccs-touch-mode .btn { min-height: 44px; }
</style>