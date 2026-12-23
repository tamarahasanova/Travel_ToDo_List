<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Travel Insights | Reports & Analytics</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
:root{--wine:#720b22;--wine2:#4d0718;--ink:#202538;--muted:#788095;--paper:#f5f6fa;--line:#e8eaf0;--blue:#4057d6;--teal:#159b8b;--gold:#e7a43b;--red:#d94c62;--shadow:0 12px 34px rgba(29,37,65,.07)}
*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font-family:Inter,system-ui,-apple-system,"Segoe UI",sans-serif}
.topbar{background:linear-gradient(115deg,var(--wine2),var(--wine) 65%,#92233d);color:#fff;padding:22px max(22px,calc((100% - 1240px)/2))}
.topinner{max-width:1240px;margin:auto;display:flex;align-items:center;justify-content:space-between;gap:16px}.brand{display:flex;align-items:center;gap:12px}.brand-logo{width:48px;height:48px;border-radius:14px;object-fit:cover;display:block;flex:none}.brand small{display:block;color:#f0cbd3;font-size:10px;letter-spacing:1.8px;text-transform:uppercase}.brand h1{font-size:21px;margin:3px 0 0}.actions{display:flex;gap:8px;flex-wrap:wrap}.actions a,.actions button{border:1px solid #ffffff55;background:#ffffff16;color:#fff;text-decoration:none;border-radius:10px;padding:10px 13px;font-weight:700;font-size:12px;cursor:pointer}.actions a:hover,.actions button:hover{background:#fff;color:var(--wine)}
main{max-width:1240px;margin:30px auto 55px;padding:0 22px}.intro{display:flex;justify-content:space-between;align-items:flex-end;gap:18px;margin-bottom:21px}.eyebrow{color:var(--wine);font-size:10px;font-weight:850;letter-spacing:1.8px;text-transform:uppercase}h2{font-size:29px;letter-spacing:-1px;margin:6px 0}.subtitle{color:var(--muted);font-size:13px;margin:0}.updated{font-size:11px;color:var(--muted);text-align:right}
.filter,.panel,.metric{background:#fff;border:1px solid var(--line);border-radius:17px;box-shadow:var(--shadow)}.filter{padding:18px 19px;margin-bottom:19px}.sectionhead{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:14px}.sectionhead h3{font-size:14px;margin:0}.sectionhead span{font-size:11px;color:var(--muted)}
.filters{display:grid;grid-template-columns:repeat(5,minmax(120px,1fr)) auto auto;gap:10px;align-items:end}.field label{display:block;font-size:10px;color:#656d80;font-weight:800;margin:0 0 6px}.field input,.field select{width:100%;height:40px;border:1px solid #dfe3eb;border-radius:9px;background:#fbfcfe;padding:0 9px;color:var(--ink);font:inherit;font-size:12px}.field input:focus,.field select:focus{outline:3px solid #4057d620;border-color:var(--blue)}.apply,.reset{height:40px;padding:0 14px;border-radius:9px;font-weight:750;cursor:pointer}.apply{border:0;background:var(--wine);color:#fff}.reset{border:1px solid var(--line);background:#fff;color:#596174}
.metrics{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:18px}.metric{padding:17px 18px;position:relative;overflow:hidden}.metric:after{content:"";position:absolute;width:88px;height:88px;border-radius:50%;right:-30px;top:-37px;background:var(--tint)}.metric-top{display:flex;align-items:center;justify-content:space-between;color:var(--muted);font-size:11px;font-weight:750}.metric-icon{width:33px;height:33px;border-radius:11px;display:grid;place-items:center;background:var(--tint);color:var(--tone);font-size:16px}.metric strong{display:block;font-size:30px;letter-spacing:-1px;margin:12px 0 2px}.metric small{font-size:10px;color:var(--muted)}.blue{--tone:#4057d6;--tint:#edf0ff}.green{--tone:#159b8b;--tint:#e7f7f3}.gold{--tone:#bd8120;--tint:#fff5e3}.red{--tone:#d94c62;--tint:#fff0f2}
.charts{display:grid;grid-template-columns:1fr 1fr 1fr;gap:15px}.panel{padding:18px;min-width:0}.panel.wide{grid-column:span 2}.panelhead{margin-bottom:12px}.panelhead h3{font-size:13px;margin:0 0 4px}.panelhead p{font-size:10px;color:var(--muted);margin:0}.chart{height:225px;position:relative}.chart.short{height:210px}.note{font-size:10px;color:var(--muted);margin-top:8px}
.tables{display:grid;grid-template-columns:1fr 1fr;gap:15px;margin-top:15px}.tablewrap{overflow-x:auto}table{width:100%;border-collapse:collapse;min-width:360px}th{text-align:left;font-size:9px;letter-spacing:.8px;text-transform:uppercase;color:#8a91a0;padding:9px 7px;border-bottom:1px solid var(--line)}td{padding:11px 7px;border-bottom:1px solid #f0f1f5;font-size:11px;color:#424a5d}tr:last-child td{border-bottom:0}.task{font-weight:750;color:#30384b}.pill{display:inline-block;padding:4px 8px;border-radius:20px;font-size:9px;font-weight:750;background:#f0f2f7;color:#596174}.pill.redpill{background:#fff0f2;color:#c43e55}.empty{text-align:center;color:var(--muted);padding:22px 8px}.footer{text-align:center;color:#9aa0ad;font-size:10px;margin-top:24px}
@media(max-width:1000px){.filters{grid-template-columns:repeat(3,1fr)}.charts{grid-template-columns:1fr 1fr}.panel.wide{grid-column:span 2}}
@media(max-width:650px){main{padding:0 13px;margin-top:20px}.topbar{padding:16px}.topinner,.intro{align-items:flex-start;flex-direction:column}.updated{text-align:left}.metrics{grid-template-columns:1fr 1fr}.filters{grid-template-columns:1fr 1fr}.charts,.tables{grid-template-columns:1fr}.panel.wide{grid-column:auto}h2{font-size:24px}.actions{width:100%}}
@media(max-width:390px){.metrics,.filters{grid-template-columns:1fr}}
@media print{.topbar,.filter,.actions{display:none!important}body{background:#fff}.panel,.metric{box-shadow:none;break-inside:avoid}main{margin:0;max-width:none}}
</style>
</head>
<body>
<header class="topbar"><div class="topinner"><div class="brand"><img class="brand-logo" src="brand-logo.png" alt="Travel To-Do List logo"><div><small>Travel To-Do List</small><h1>Travel Insights</h1></div></div><div class="actions"><a href="dashboard.html">← Task dashboard</a><button onclick="window.print()">Print report</button><button onclick="exportCSV()">Export CSV ↓</button></div></div></header>
<main>
<section class="intro"><div><div class="eyebrow">Your planning overview</div><h2>Reports &amp; Analytics</h2><p class="subtitle">A clear picture of your travel plans, priorities and deadlines.</p></div><div class="updated" id="updatedAt">Preparing your report…</div></section>
<section class="filter"><div class="sectionhead"><h3>Explore your data</h3><span>Statistics update when filters are applied</span></div><div class="filters">
<div class="field"><label for="startDate">CREATED FROM</label><input type="date" id="startDate"></div>
<div class="field"><label for="endDate">CREATED TO</label><input type="date" id="endDate"></div>
<div class="field"><label for="filterCategory">CATEGORY</label><select id="filterCategory"><option value="">All categories</option><option value="1">Booking</option><option value="2">Transportation</option><option value="3">Sightseeing</option><option value="4">Shopping</option><option value="5">Dining</option></select></div>
<div class="field"><label for="filterStatus">STATUS</label><select id="filterStatus"><option value="">All statuses</option><option value="1">Pending</option><option value="2">In Progress</option><option value="3">Completed</option><option value="4">Cancelled</option></select></div>
<div class="field"><label for="filterPriority">PRIORITY</label><select id="filterPriority"><option value="">All priorities</option><option value="1">Low</option><option value="2">Normal</option><option value="3">High</option><option value="4">Urgent</option><option value="5">Critical</option></select></div>
<button class="apply" onclick="loadReport()">Apply</button><button class="reset" onclick="resetFilters()">Reset</button></div></section>
<section class="metrics">
<article class="metric blue"><div class="metric-top">Total tasks <span class="metric-icon">▤</span></div><strong id="totalTasks">—</strong><small>Tasks matching your filters</small></article>
<article class="metric green"><div class="metric-top">Completed <span class="metric-icon">✓</span></div><strong id="completedTasks">—</strong><small>Successfully completed tasks</small></article>
<article class="metric gold"><div class="metric-top">Completion rate <span class="metric-icon">◉</span></div><strong id="completionRate">—</strong><small>Completed / total tasks</small></article>
<article class="metric red"><div class="metric-top">Overdue <span class="metric-icon">!</span></div><strong id="overdueTasks">—</strong><small>Unfinished tasks past due date</small></article>
</section>
<section class="charts">
<article class="panel"><div class="panelhead"><h3>Task status</h3><p>How your tasks are progressing</p></div><div class="chart"><canvas id="statusChart"></canvas></div></article>
<article class="panel"><div class="panelhead"><h3>Priority landscape</h3><p>Where attention is needed</p></div><div class="chart"><canvas id="priorityChart"></canvas></div></article>
<article class="panel"><div class="panelhead"><h3>Tasks by category</h3><p>Distribution across travel activities</p></div><div class="chart"><canvas id="categoryChart"></canvas></div></article>
<article class="panel wide"><div class="panelhead"><h3>Planning activity</h3><p>Number of tasks created each month</p></div><div class="chart short"><canvas id="monthlyChart"></canvas></div><div class="note">Based on task creation dates stored in your database.</div></article>
<article class="panel"><div class="panelhead"><h3>Quick read</h3><p>Key numbers at a glance</p></div><div id="quickRead" class="note">Loading report…</div></article>
</section>
<section class="tables">
<article class="panel"><div class="panelhead"><h3>Overdue attention</h3><p>Unfinished tasks past their due date</p></div><div class="tablewrap"><table><thead><tr><th>Task</th><th>Due date</th><th>Priority</th></tr></thead><tbody id="overdueBody"><tr><td colspan="3" class="empty">Loading…</td></tr></tbody></table></div></article>
<article class="panel"><div class="panelhead"><h3>Coming up next</h3><p>Deadlines in the next 7 days</p></div><div class="tablewrap"><table><thead><tr><th>Task</th><th>Due date</th><th>Status</th></tr></thead><tbody id="upcomingBody"><tr><td colspan="3" class="empty">Loading…</td></tr></tbody></table></div></article>
</section>
<p class="footer">Travel Insights · Reports are calculated from your live MySQL database.</p>
</main>
<script>
let charts={},latestReport=null;
function baseOptions(){return{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:"bottom",labels:{usePointStyle:true,boxWidth:8,padding:14,font:{size:10}}}}};}
function draw(id,type,labels,values,colors,horizontal=false){if(charts[id])charts[id].destroy();let o=baseOptions();if(type==="bar"){o.indexAxis=horizontal?"y":"x";o.plugins.legend={display:false};o.scales={x:{beginAtZero:true,ticks:{precision:0},grid:{color:"#eef0f4"}},y:{grid:{display:false}}};}if(type==="line"){o.plugins.legend={display:false};o.scales={y:{beginAtZero:true,ticks:{precision:0},grid:{color:"#eef0f4"}},x:{grid:{display:false}}};}charts[id]=new Chart(document.getElementById(id),{type,data:{labels,datasets:[{data:values,backgroundColor:colors,borderColor:colors,borderWidth:type==="line"?3:0,borderRadius:type==="bar"?7:0,fill:type==="line",tension:.35,pointRadius:type==="line"?4:0}]},options:o});}
function safe(v){return String(v??"").replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#039;"}[c]));}
function renderTable(id,rows,overdue){let body=document.getElementById(id);if(!rows.length){body.innerHTML='<tr><td colspan="3" class="empty">Nothing to show for these filters.</td></tr>';return;}body.innerHTML=rows.map(r=>`<tr><td class="task">${safe(r.label)}</td><td>${safe(r.dueDate)}</td><td><span class="pill ${overdue?"redpill":""}">${safe(overdue?r.priorityName:r.statusName)}</span></td></tr>`).join("");}
function loadReport(){let p=new URLSearchParams();["startDate","endDate","filterCategory","filterStatus","filterPriority"].forEach(id=>{let v=document.getElementById(id).value;if(v)p.append(({filterCategory:"category",filterStatus:"status",filterPriority:"priority"}[id]||id),v);});document.getElementById("updatedAt").textContent="Updating report…";fetch("get_reports.php?"+p.toString()).then(r=>{if(!r.ok)throw new Error("The report could not be loaded.");return r.json();}).then(d=>{if(d.error)throw new Error(d.error);latestReport=d;renderReport(d);document.getElementById("updatedAt").textContent="Updated "+new Date().toLocaleString();}).catch(e=>{document.getElementById("updatedAt").textContent="Report unavailable";document.getElementById("quickRead").textContent=e.message;console.error(e);});}
function renderReport(d){let k=d.kpis;document.getElementById("totalTasks").textContent=k.totalTasks;document.getElementById("completedTasks").textContent=k.completedTasks;document.getElementById("completionRate").textContent=k.completionRate+"%";document.getElementById("overdueTasks").textContent=k.overdueTasks;
let s=d.status.map(x=>x.label),sv=d.status.map(x=>+x.total),p=d.priority.map(x=>x.label),pv=d.priority.map(x=>+x.total),c=d.category.map(x=>x.label),cv=d.category.map(x=>+x.total),m=d.monthly.map(x=>x.month),mv=d.monthly.map(x=>+x.total);
draw("statusChart","doughnut",s,sv,["#159b8b","#4057d6","#e7a43b","#a6adba"]);draw("priorityChart","bar",p,pv,["#b8c1f5","#8090ed","#5268dc","#d68a37","#c84b61"]);draw("categoryChart","bar",c,cv,["#720b22","#4057d6","#159b8b","#e7a43b","#8b75c9"],true);draw("monthlyChart","line",m,mv,"#4057d6");
document.getElementById("quickRead").innerHTML=`<p><b>${k.inProgressTasks}</b> task(s) in progress</p><p><b>${k.overdueTasks}</b> unfinished task(s) overdue</p><p><b>${k.completionRate}%</b> completion rate</p><p><b>${d.category.length}</b> categories represented</p>`;renderTable("overdueBody",d.overdue,true);renderTable("upcomingBody",d.upcoming,false);}
function resetFilters(){["startDate","endDate","filterCategory","filterStatus","filterPriority"].forEach(id=>document.getElementById(id).value="");loadReport();}
function exportCSV(){
 if(!latestReport)return;
 const quote=v=>'"'+String(v??"").replace(/"/g,'""')+'"';
 const rows=[
 ["TRAVEL TO-DO LIST — FULL REPORT"],["Generated on",new Date().toLocaleString()],[],
 ["SUMMARY"],["Total tasks",latestReport.kpis.totalTasks],
 ["Completed tasks",latestReport.kpis.completedTasks],
 ["Completion rate",latestReport.kpis.completionRate+"%"],
 ["Overdue tasks",latestReport.kpis.overdueTasks],
 ["In-progress tasks",latestReport.kpis.inProgressTasks],[],
 ["TASK DETAILS"],["Task","Category","Status","Priority","Companion","Created date","Due date","Deadline group"],
 ...latestReport.tasks.map(t=>[t.label,t.categoryName,t.statusName,t.priorityName,t.companionName,t.createdDate,t.dueDate,t.deadlineGroup]),
 [],["STATUS DISTRIBUTION"],["Status","Number of tasks"],...latestReport.status.map(x=>[x.label,x.total]),
 [],["PRIORITY DISTRIBUTION"],["Priority","Number of tasks"],...latestReport.priority.map(x=>[x.label,x.total]),
 [],["CATEGORY DISTRIBUTION"],["Category","Number of tasks"],...latestReport.category.map(x=>[x.label,x.total])
 ];
 const csv="\uFEFF"+rows.map(r=>r.map(quote).join(",")).join("\r\n");
 const blob=new Blob([csv],{type:"text/csv;charset=utf-8"});
 const a=document.createElement("a");a.href=URL.createObjectURL(blob);
 a.download="travel-insights-full-report.csv";a.click();URL.revokeObjectURL(a.href);
}document.addEventListener("DOMContentLoaded",loadReport);
</script>
</body></html>