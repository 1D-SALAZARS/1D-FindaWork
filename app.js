(() => {
  const read=(k,d=[])=>{try{return JSON.parse(localStorage.getItem(k))??d}catch{return d}};
  const write=(k,v)=>localStorage.setItem(k,JSON.stringify(v));
  const titleOf=e=>e?.querySelector(".job-title,.job-name")?.textContent?.trim()||"";
  const feed=document.querySelector(".jobs-feed,.job-list");
  if(feed) read("cwf.jobs").slice().reverse().forEach(j=>{
    const a=document.createElement("a"); a.href="../jobdetails/job-details.html"; a.className="job-card-link";
    a.innerHTML='<div class="job-card"><div class="card-top"><div class="job-icon green-bg"><i class="fa-solid fa-briefcase"></i></div><div class="job-header-info"><h2 class="job-title"></h2><p class="location-text"></p></div><button class="bookmark-btn" type="button" aria-label="Save job"><i class="fa-regular fa-heart"></i></button></div><div class="card-bottom"><span class="meta-info"></span><strong class="job-price"></strong></div></div>';
    a.querySelector(".job-title").textContent=j.title; a.querySelector(".location-text").textContent=j.location;
    a.querySelector(".meta-info").textContent=j.date||"Date to be arranged"; a.querySelector(".job-price").textContent="₱"+j.pay; feed.prepend(a);
  });
  document.querySelectorAll(".search-input").forEach(input=>input.addEventListener("input",()=>{
    const q=input.value.toLowerCase().trim();
    document.querySelectorAll(".job-card-link").forEach(c=>c.hidden=!c.textContent.toLowerCase().includes(q));
  }));
  document.querySelectorAll(".filter-pill").forEach(p=>p.addEventListener("click",()=>{
    document.querySelectorAll(".filter-pill").forEach(x=>x.classList.toggle("active",x===p));
    const q=p.textContent.trim().toLowerCase();
    document.querySelectorAll(".job-card-link").forEach(c=>c.hidden=q!=="all"&&!c.textContent.toLowerCase().includes(q));
  }));
  document.addEventListener("click",e=>{
    const b=e.target.closest(".bookmark-btn"); if(!b)return;
    e.preventDefault();e.stopPropagation();
    const t=titleOf(b.closest(".job-card-link,.job-card")), saved=read("cwf.saved");
    const next=saved.includes(t)?saved.filter(x=>x!==t):[...saved,t]; write("cwf.saved",next);
    const i=b.querySelector("i"); if(i){i.classList.toggle("fa-solid",next.includes(t));i.classList.toggle("fa-regular",!next.includes(t));}
    b.setAttribute("aria-pressed",String(next.includes(t)));
  });
  document.querySelectorAll(".bookmark-btn").forEach(b=>{
    const active=read("cwf.saved").includes(titleOf(b.closest(".job-card-link,.job-card")));
    const i=b.querySelector("i");if(i&&active){i.classList.remove("fa-regular");i.classList.add("fa-solid");}
    b.setAttribute("aria-pressed",String(active));
  });
  const form=document.querySelector(".post-job-form");
  if(form)form.addEventListener("submit",e=>{
    e.preventDefault();const f=form.querySelectorAll("input,select,textarea");
    const [title,category,jobLocation,date,pay,rate,description]=Array.from(f,x=>x.value.trim());
    if(!title||!category||!jobLocation||!pay||Number(pay)<=0||!description){form.reportValidity();return;}
    const jobs=read("cwf.jobs");jobs.push({title,category,location:jobLocation,date,pay,rate,description});write("cwf.jobs",jobs);
    alert("Job added to this browser's demo feed.");location.href="../findjob/find-jobs.html";
  });
  const apply=document.querySelector(".apply-btn");
  if(apply)apply.addEventListener("click",()=>{
    const t=document.querySelector(".job-meta-header .job-title")?.textContent?.trim()||"this job";
    const a=read("cwf.applications");if(!a.includes(t))a.push(t);write("cwf.applications",a);
    alert("Your interest was saved in this browser demo.");
  });
  const review=document.querySelector(".review-textarea");
  if(review){review.maxLength=300;const c=document.querySelector(".char-counter");const update=()=>{if(c)c.textContent=review.value.length+" / 300"};review.addEventListener("input",update);update();}
})();