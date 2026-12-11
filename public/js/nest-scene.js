/* The 3D nest in the hero: three.js r128 particles and a lit word behind them. */
{
const cv=document.getElementById('stage'),hero=document.getElementById('hero'),HW=()=>hero.clientWidth,HH=()=>hero.clientHeight;
let renderer=null;
try{if(window.THREE)renderer=new THREE.WebGLRenderer({canvas:cv,antialias:false,alpha:false,powerPreference:'high-performance'})}catch(e){}
if(!renderer)hero.classList.add('nogl')
if(renderer){
renderer.setPixelRatio(Math.min(devicePixelRatio,2));
renderer.setClearColor(0x040404,1);renderer.autoClear=false;

const wall=document.createElement('canvas'),wx=wall.getContext('2d');
function rng(seed){return()=>(seed=(seed*16807)%2147483647)/2147483647}
let wTex=null,maskTex=null,maskCanvas=null,letterPath=null;
function paintWall(){
  const dpr=Math.min(devicePixelRatio,2),w=HW(),h=HH(),W2=w*dpr,H2=h*dpr;wall.width=W2;wall.height=H2;wx.setTransform(dpr,0,0,dpr,0,0);
  const mk=()=>{const c=document.createElement('canvas');c.width=W2;c.height=H2;const x=c.getContext('2d');x.setTransform(dpr,0,0,dpr,0,0);return[c,x]};
  const cx=w/2,cy=h*.47,M=Math.max(w,h);
  const bg=wx.createRadialGradient(cx,cy,0,cx,cy,M*.8);bg.addColorStop(0,'#120c08');bg.addColorStop(.45,'#090706');bg.addColorStop(1,'#040404');wx.fillStyle=bg;wx.fillRect(0,0,w,h);
  const fs=Math.min(w*.27,h*.5);
  const [t,tx]=mk();tx.font=`700 ${fs}px Sora, system-ui, sans-serif`;tx.textAlign='center';tx.textBaseline='middle';try{tx.letterSpacing=(fs*.06)+'px'}catch(e){}
  tx.fillStyle='#fff';tx.fillText(cv.dataset.word||'NEST',cx,cy);
  {const q=4,mw=Math.ceil(w/q),mh=Math.ceil(h/q),mc=document.createElement('canvas');mc.width=mw;mc.height=mh;const mx=mc.getContext('2d');mx.drawImage(t,0,0,W2,H2,0,0,mw,mh);
   const md=mx.getImageData(0,0,mw,mh).data,A=(x,y)=>x<0||y<0||x>=mw||y>=mh?0:md[(y*mw+x)*4+3];const E=[];
   for(let y=0;y<mh;y++)for(let x=0;x<mw;x++)if(A(x,y)>128&&(A(x-1,y)<=128||A(x+1,y)<=128||A(x,y-1)<=128||A(x,y+1)<=128))E.push([x,y]);
   const used=new Uint8Array(E.length),P=[];let cur=0;for(let i=1;i<E.length;i++)if(E[i][0]<E[cur][0])cur=i;
   for(let k=0;k<E.length;k++){used[cur]=1;P.push(E[cur]);let bi=-1,bd=1e9;const [ax,ay]=E[cur];for(let i=0;i<E.length;i++)if(!used[i]){const dx=E[i][0]-ax,dy=E[i][1]-ay,d=dx*dx+dy*dy;if(d<bd){bd=d;bi=i;if(d<=2)break}}if(bi<0)break;cur=bi}
   const J=P.map((p,i)=>i>0&&Math.hypot(p[0]-P[i-1][0],p[1]-P[i-1][1])>3);const F=new Float32Array(P.length);let last=-1e9;
   for(let i=0;i<P.length;i++){if(J[i])last=i;F[i]=i-last}last=1e9;for(let i=P.length-1;i>=0;i--){if(J[i])last=i;F[i]=Math.min(1,Math.min(F[i],last-i)/12)}
   letterPath={pts:P.map(p=>[(p[0]+.5)*q/w,1-(p[1]+.5)*q/h]),fade:F}}
  maskTex&&(maskTex.image=t,maskTex.needsUpdate=true);maskCanvas=t;
  const tint=(col,a)=>{const [c,x]=mk();x.setTransform(1,0,0,1,0,0);x.drawImage(t,0,0);x.globalCompositeOperation='source-in';x.setTransform(dpr,0,0,dpr,0,0);x.fillStyle=col;x.fillRect(0,0,w,h);return c};
  const lit=wx.createRadialGradient(cx,cy,fs*.15,cx,cy,M*.55);lit.addColorStop(0,'rgba(255,170,100,.075)');lit.addColorStop(.35,'rgba(150,104,78,.04)');lit.addColorStop(1,'rgba(90,104,140,.018)');
  const face=tint(lit),rim=tint((()=>{const g=wx.createRadialGradient(cx,cy,0,cx,cy,M*.5);g.addColorStop(0,'rgba(255,206,150,.16)');g.addColorStop(1,'rgba(255,214,160,.02)');return g})()),shade=tint('#000');
  wx.save();wx.shadowColor='rgba(0,0,0,.5)';wx.shadowBlur=fs*.12;wx.shadowOffsetY=fs*.04;wx.drawImage(shade,0,0,W2,H2,0,0,w,h);wx.restore();
  wx.drawImage(rim,0,0,W2,H2,0,-Math.max(1.2,fs*.006),w,h);
  wx.drawImage(face,0,0,W2,H2,0,0,w,h);
  const glow=wx.createRadialGradient(cx,cy,0,cx,cy,fs*1.25);glow.addColorStop(0,'rgba(255,150,70,.07)');glow.addColorStop(.5,'rgba(255,120,60,.06)');glow.addColorStop(1,'rgba(255,120,60,0)');
  wx.globalCompositeOperation='screen';wx.fillStyle=glow;wx.fillRect(0,0,w,h);wx.globalCompositeOperation='source-over';
  const v=wx.createRadialGradient(cx,cy,Math.min(w,h)*.3,cx,cy,M*.78);v.addColorStop(0,'rgba(4,4,4,0)');v.addColorStop(1,'rgba(4,4,4,.9)');wx.fillStyle=v;wx.fillRect(0,0,w,h);if(wTex)wTex.needsUpdate=true;
}
wTex=new THREE.CanvasTexture(wall);wTex.minFilter=THREE.LinearFilter;const bgCam=new THREE.OrthographicCamera(-1,1,1,-1,0,1),bgScene=new THREE.Scene();
maskTex=new THREE.CanvasTexture(maskCanvas);maskTex.minFilter=THREE.LinearFilter;
const BU={map:{value:wTex},mask:{value:maskTex},opacity:{value:0},uL1:{value:new THREE.Vector2(-9,-9)},uL2:{value:new THREE.Vector2(-9,-9)},uI1:{value:0},uI2:{value:0},uAsp:{value:1}};
const bgMat=new THREE.ShaderMaterial({uniforms:BU,transparent:true,depthWrite:false,
vertexShader:`varying vec2 vUv;void main(){vUv=uv;gl_Position=projectionMatrix*modelViewMatrix*vec4(position,1.);}`,
fragmentShader:`uniform sampler2D map,mask;uniform float opacity,uAsp,uI1,uI2;uniform vec2 uL1,uL2;varying vec2 vUv;
vec3 lit(vec2 L,float I,vec3 col,float m){vec2 d=(vUv-L)*vec2(uAsp,1.);float r=dot(d,d);return I*(col*m*(exp(-r*260.)*.55+exp(-r*2600.)*.9)+col*(exp(-r*90000.)*1.4+exp(-r*9000.)*.35));}
void main(){vec3 b=texture2D(map,vUv).rgb;float m=texture2D(mask,vUv).a;
vec3 c=b+lit(uL1,uI1,vec3(1.,.78,.5),m)+lit(uL2,uI2,vec3(.82,.9,1.),m);gl_FragColor=vec4(c,opacity);}`}),bgMesh=new THREE.Mesh(new THREE.PlaneGeometry(2,2),bgMat);bgScene.add(bgMesh);
paintWall();if(document.fonts)document.fonts.load('700 100px Sora').then(paintWall).catch(()=>{});
const scene=new THREE.Scene();
const cam=new THREE.PerspectiveCamera(45,1,.1,100);cam.position.set(0,0,5.4);

const N=HW()<600?16000:26000;
const pA=new Float32Array(N*3),pB=new Float32Array(N*3),pC=new Float32Array(N*3),rnd=new Float32Array(N);
const ga=Math.PI*(3-Math.sqrt(5));
for(let i=0;i<N;i++){
  const r=Math.random();rnd[i]=r;
  if(i<N*.16){const u=Math.cbrt(Math.random())*.34,y=1-Math.random()*2,rr=Math.sqrt(1-y*y),th=Math.random()*6.283;
    pA.set([Math.cos(th)*rr*u,y*u+.02,Math.sin(th)*rr*u],i*3);rnd[i]=.9+Math.random()*.1;
  }else{const k=i%160,sr=(k*9301+49297)%233280/233280,sr2=(k*4271+1931)%1000/1000,a0=sr*6.283,L=1.6+sr2*2.6,ph=Math.random();
    const phi=a0+ph*L,th=1.05+(.55*sr2)+.22*Math.sin(phi*(2+k%3)+k),R=1.35,jit=()=>(Math.random()-.5)*.035;
    pA.set([Math.sin(th)*Math.cos(phi)*R+jit(),-Math.cos(th)*R*.75+.32+jit(),Math.sin(th)*Math.sin(phi)*R+jit()],i*3);rnd[i]=Math.random()*.72;}
  const t=Math.random()*Math.PI*2,p=2,q=3,kr=.62*(2+Math.cos(q*t)),tu=.16*Math.sqrt(Math.random()),ta=Math.random()*Math.PI*2;
  pB.set([kr*Math.cos(p*t)*.5+Math.cos(ta)*tu,kr*Math.sin(p*t)*.5+Math.sin(ta)*tu,-.62*Math.sin(q*t)*.6+Math.cos(ta+1)*tu],i*3);
  const arm=i%3,d=Math.pow(Math.random(),.6)*1.7,ang=arm*2.094+d*2.4+(Math.random()-.5)*.5/(d+.3);
  pC.set([Math.cos(ang)*d,(Math.random()-.5)*.12*(1.8-d),Math.sin(ang)*d],i*3);
}
const geo=new THREE.BufferGeometry();
geo.setAttribute('position',new THREE.BufferAttribute(pA,3));
geo.setAttribute('pB',new THREE.BufferAttribute(pB,3));
geo.setAttribute('pC',new THREE.BufferAttribute(pC,3));
geo.setAttribute('rnd',new THREE.BufferAttribute(rnd,1));

const noise=`vec3 m289(vec3 x){return x-floor(x*(1./289.))*289.;}vec4 m289(vec4 x){return x-floor(x*(1./289.))*289.;}vec4 perm(vec4 x){return m289(((x*34.)+1.)*x);}vec4 tis(vec4 r){return 1.79284291400159-.85373472095314*r;}
float snoise(vec3 v){const vec2 C=vec2(1./6.,1./3.);const vec4 D=vec4(0.,.5,1.,2.);vec3 i=floor(v+dot(v,C.yyy));vec3 x0=v-i+dot(i,C.xxx);vec3 g=step(x0.yzx,x0.xyz);vec3 l=1.-g;vec3 i1=min(g.xyz,l.zxy);vec3 i2=max(g.xyz,l.zxy);vec3 x1=x0-i1+C.xxx;vec3 x2=x0-i2+C.yyy;vec3 x3=x0-D.yyy;i=m289(i);vec4 p=perm(perm(perm(i.z+vec4(0.,i1.z,i2.z,1.))+i.y+vec4(0.,i1.y,i2.y,1.))+i.x+vec4(0.,i1.x,i2.x,1.));float n_=.142857142857;vec3 ns=n_*D.wyz-D.xzx;vec4 j=p-49.*floor(p*ns.z*ns.z);vec4 x_=floor(j*ns.z);vec4 y_=floor(j-7.*x_);vec4 x=x_*ns.x+ns.yyyy;vec4 y=y_*ns.x+ns.yyyy;vec4 h=1.-abs(x)-abs(y);vec4 b0=vec4(x.xy,y.xy);vec4 b1=vec4(x.zw,y.zw);vec4 s0=floor(b0)*2.+1.;vec4 s1=floor(b1)*2.+1.;vec4 sh=-step(h,vec4(0.));vec4 a0=b0.xzyw+s0.xzyw*sh.xxyy;vec4 a1=b1.xzyw+s1.xzyw*sh.zzww;vec3 p0=vec3(a0.xy,h.x);vec3 p1=vec3(a0.zw,h.y);vec3 p2=vec3(a1.xy,h.z);vec3 p3=vec3(a1.zw,h.w);vec4 nr=tis(vec4(dot(p0,p0),dot(p1,p1),dot(p2,p2),dot(p3,p3)));p0*=nr.x;p1*=nr.y;p2*=nr.z;p3*=nr.w;vec4 m=max(.6-vec4(dot(x0,x0),dot(x1,x1),dot(x2,x2),dot(x3,x3)),0.);m=m*m;return 42.*dot(m*m,vec4(dot(p0,x0),dot(p1,x1),dot(p2,x2),dot(p3,x3)));}`;

const U={uTime:{value:0},uAmp:{value:0},uSpin:{value:0},uW:{value:new THREE.Vector3(1,0,0)},uPix:{value:renderer.getPixelRatio()},uStir:{value:0},uWake:{value:0},uGlow:{value:0},uGraph:{value:1},uLI:{value:0},uL1:{value:new THREE.Vector3(9,9,9)},uL2:{value:new THREE.Vector3(9,9,9)},uPoint:{value:new THREE.Vector3(9,9,9)},
  uC1:{value:new THREE.Color()},uC2:{value:new THREE.Color()},uC3:{value:new THREE.Color()}};
const mat=new THREE.ShaderMaterial({uniforms:U,transparent:true,depthWrite:false,blending:THREE.AdditiveBlending,
vertexShader:`attribute vec3 pB;attribute vec3 pC;attribute float rnd;uniform float uTime,uAmp,uSpin,uPix,uStir,uWake,uGlow,uLI;uniform vec3 uW,uPoint,uL1,uL2;varying float vR,vG,vL;${noise}
void main(){vec3 p=position*uW.x+pB*uW.y+pC*uW.z;float t=uTime*.25;
vec3 n=vec3(snoise(p*1.3+t),snoise(p*1.3+t+17.),snoise(p*1.3+t+31.));
p+=n*(.07+uAmp*.32+uStir*.5);
float a=uSpin*(.45+rnd*.9);float c=cos(a),s=sin(a);p.xz=mat2(c,-s,s,c)*p.xz;
p*=1.+.03*sin(uTime*1.4)+uAmp*.14*sin(uTime*9.+rnd*6.283);
vec3 toP=p-uPoint;float dd=length(toP);p+=normalize(toP+1e-4)*.35*exp(-dd*dd*9.)*(.4+uStir);
float st=rnd>.88?0.:.15+rnd*.6;p*=mix(.0,1.,smoothstep(st,st+.35,uWake));
vec3 a1=p-uL1,a2=p-uL2;float lt=(exp(-dot(a1,a1)*26.)+exp(-dot(a2,a2)*26.))*uLI;
vec4 mv=modelViewMatrix*vec4(p,1.);gl_Position=projectionMatrix*mv;
gl_PointSize=(1.+lt*1.3)*mix(1.,3.,uGlow)*(1.8+rnd*3.)*(1.+uAmp*.8)*uPix*(4.6/-mv.z);vR=rnd;vG=length(n);vL=lt;}`,
fragmentShader:`uniform vec3 uC1,uC2,uC3;uniform float uAmp,uGlow,uGraph;varying float vR,vG,vL;
void main(){float d=length(gl_PointCoord-.5);if(d>.5)discard;float a=pow(1.-d*2.,1.8);
vec3 c=mix(uC1,uC2,smoothstep(.1,.9,vR));c=mix(c,uC3,clamp(vG*.9-.1,0.,1.));
c=mix(vec3(dot(c,vec3(.3,.59,.11))),c,1.25);float gph=(1.-smoothstep(.34,.4,vR))*uGraph;vec3 grf=mix(vec3(.42,.45,.5),vec3(1.,1.03,1.1),pow(clamp(vG*1.4,0.,1.),1.5));c=mix(c,grf*.9,gph);float lz=clamp(vL,0.,1.);c=mix(c,vec3(1.,.92,.78),lz*.6);gl_FragColor=vec4(c*(mix(.78+uAmp*.55,1.2,uGlow)+lz*1.1),a*mix(.85,.016,uGlow)*(1.-gph*uGlow*(1.-lz))+lz*uGlow*.05);}`});
const pts=new THREE.Points(geo,mat);const halo=new THREE.Points(geo,mat.clone());halo.material.uniforms=Object.assign({},U,{uGlow:{value:1}});halo.renderOrder=-1;pts.add(halo);scene.add(pts);
const lg=new THREE.BufferGeometry();lg.setAttribute('position',new THREE.BufferAttribute(new Float32Array(6),3));lg.setAttribute('tint',new THREE.BufferAttribute(new Float32Array([1,.86,.62,.85,.93,1]),3));
const lmat=new THREE.ShaderMaterial({uniforms:{uPix:U.uPix,uLI:U.uLI,uTime:U.uTime},transparent:true,depthWrite:false,blending:THREE.AdditiveBlending,
vertexShader:`attribute vec3 tint;uniform float uPix,uLI,uTime;varying vec3 vT;void main(){vT=tint;vec4 mv=modelViewMatrix*vec4(position,1.);gl_Position=projectionMatrix*mv;gl_PointSize=uPix*(70.+8.*sin(uTime*3.+position.x*9.))*(4.6/-mv.z)*uLI;}`,
fragmentShader:`varying vec3 vT;void main(){vec2 q=gl_PointCoord-.5;float d=dot(q,q);float k=exp(-d*260.)*1.8+exp(-d*30.)*.45+exp(-d*8.)*.12;gl_FragColor=vec4(vT*k,1.);}`});
const lights=new THREE.Points(lg,lmat);lights.visible=false;
const bowl=(phi,th)=>[Math.sin(th)*Math.cos(phi)*1.35,-Math.cos(th)*1.35*.75+.32,Math.sin(th)*Math.sin(phi)*1.35];

const pal=[['#e8892e','#ffd08a','#ff7a52'],['#e07a6a','#ffd9b0','#f6a6c1'],['#5f7fb8','#e6f0ff','#9fd6c8']];
let palT=0;const cur=pal[0].map(h=>new THREE.Color(h)),tgt=pal[0].map(h=>new THREE.Color(h));

const modes={idle:{w:[1,0,0],spin:.1,amp:.04},listen:{w:[1,0,0],spin:.04,amp:.3},
think:{w:[0,1,0],spin:1.3,amp:.15},speak:{w:[0,0,1],spin:.35,amp:.25}};
let mode='idle',wake=0,talk=0;const W=new THREE.Vector3(1,0,0);
/* a slow, unattended cycle: the nest rests, listens, weaves a thought, then opens as it speaks */
const cycle=[['idle',9000],['listen',3500],['think',5000],['speak',5500]];let ci=0;
function step(){mode=cycle[ci][0];const d=cycle[ci][1];ci=(ci+1)%cycle.length;setTimeout(step,d)}
const reduceM=matchMedia('(prefers-reduced-motion: reduce)').matches;if(!reduceM)setTimeout(step,6000);
setInterval(()=>{if(mode==='speak')talk=.6+Math.random()*.6},180);

const mouse={x:0,y:0,tx:0,ty:0,down:false};let stir=0;
const ray=new THREE.Raycaster(),ndc=new THREE.Vector2(),plane=new THREE.Plane(new THREE.Vector3(0,0,1),0),hit=new THREE.Vector3();
cv.addEventListener('pointermove',e=>{const r=cv.getBoundingClientRect();mouse.tx=(e.clientX-r.left)/r.width*2-1;mouse.ty=(e.clientY-r.top)/r.height*2-1;ndc.set(mouse.tx,-mouse.ty);ray.setFromCamera(ndc,cam);if(ray.ray.intersectPlane(plane,hit))U.uPoint.value.copy(hit)});
cv.addEventListener('pointerdown',()=>{mouse.down=true});
addEventListener('pointerup',()=>mouse.down=false);
cv.addEventListener('pointerleave',()=>{U.uPoint.value.set(9,9,9);mouse.tx=mouse.ty=0;mouse.down=false});

function size(){const w=HW(),h=HH();renderer.setSize(w,h,false);cam.aspect=w/h;cam.position.z=w<h?7.2:5.4;cam.updateProjectionMatrix()}
let wallT;const ro=new ResizeObserver(()=>{size();clearTimeout(wallT);wallT=setTimeout(paintWall,150)});ro.observe(hero);size();

const reduce=matchMedia('(prefers-reduced-motion: reduce)').matches;
let last=performance.now(),time=0,spin=0,amp=0,running=false;
function frame(now){if(!running)return;const dt=Math.min(.05,(now-last)/1000);last=now;const sp=reduce?.25:1;time+=dt*sp;
  const M=modes[mode];W.lerp(new THREE.Vector3(...M.w),Math.min(1,dt*2.2));U.uW.value.copy(W).divideScalar(W.x+W.y+W.z||1);
  talk*=Math.pow(.02,dt);
  let target=M.amp+(mode==='speak'?talk*.55:0)+(mode==='listen'?.12*Math.sin(time*3):0);
  amp+=(target-amp)*Math.min(1,dt*6);U.uAmp.value=amp;
  stir+=((mouse.down?1:0)-stir)*Math.min(1,dt*(mouse.down?3:1.5));U.uStir.value=stir;
  spin+=dt*sp*(M.spin+stir*2);U.uSpin.value=spin;U.uTime.value=time;{const a=bowl(1.5708+1.15*Math.sin(time*.38),.86+.12*Math.sin(time*.9)),b=bowl(1.5708+1.15*Math.sin(time*.29+2.2),.8+.12*Math.sin(time*.7+1));U.uL1.value.set(...a);U.uL2.value.set(...b);const lp=lg.attributes.position;lp.setXYZ(0,...a);lp.setXYZ(1,...b);lp.needsUpdate=true;U.uLI.value=0}wake=Math.min(1,wake+dt*(reduce?3:.45));U.uWake.value=wake;
  mouse.x+=(mouse.tx-mouse.x)*dt*3;mouse.y+=(mouse.ty-mouse.y)*dt*3;
  pts.rotation.y=mouse.x*.6;pts.rotation.x=mouse.y*.45+.38*U.uW.value.x+.5*U.uW.value.z;
  cur.forEach((c,i)=>c.lerp(tgt[i],Math.min(1,dt*2)));U.uC1.value.copy(cur[0]);U.uC2.value.copy(cur[1]);U.uC3.value.copy(cur[2]);
  const em=Math.min(1,Math.max(0,(time-.5)/3.6)),ee=1-Math.pow(1-em,3);BU.opacity.value=ee;BU.uAsp.value=HW()/HH();if(letterPath){const L=letterPath.pts,n=L.length,f=letterPath.fade;const at=(o,sp,dir)=>{let u=((time*sp*dir+o)%n+n)%n,i=Math.floor(u),j=(i+1)%n,k=u-i;return[L[i][0]+(L[j][0]-L[i][0])*k,L[i][1]+(L[j][1]-L[i][1])*k,f[i]]};const p1=at(0,38,1),p2=at(n*.5,31,-1),on=Math.min(1,Math.max(0,(time-3)/1.5));BU.uL1.value.set(p1[0],p1[1]);BU.uL2.value.set(p2[0],p2[1]);BU.uI1.value=p1[2]*on;BU.uI2.value=p2[2]*on}const sc=1.05+.06*(1-ee);bgMesh.scale.set(sc,sc,1);
  if(!reduce)bgMesh.position.set(-mouse.x*.025,mouse.y*.025,0);
  renderer.clear();renderer.render(bgScene,bgCam);renderer.render(scene,cam);requestAnimationFrame(frame)}
const vio=new IntersectionObserver(es=>{const v=es[0].isIntersecting;if(v&&!running){running=true;last=performance.now();requestAnimationFrame(frame)}else if(!v)running=false});vio.observe(hero);
}
}
