import fs from 'node:fs';
import path from 'node:path';
import zlib from 'node:zlib';

const root = process.cwd();
const width = 256, height = 256;
const crcTable = new Uint32Array(256);
for (let n = 0; n < 256; n++) { let c = n; for (let k = 0; k < 8; k++) c = (c & 1) ? (0xedb88320 ^ (c >>> 1)) : (c >>> 1); crcTable[n] = c >>> 0; }
function crc32(buf) { let c = 0xffffffff; for (const byte of buf) c = crcTable[(c ^ byte) & 255] ^ (c >>> 8); return (c ^ 0xffffffff) >>> 0; }
function chunk(type, data) { const name = Buffer.from(type); const out = Buffer.alloc(12 + data.length); out.writeUInt32BE(data.length, 0); name.copy(out, 4); data.copy(out, 8); out.writeUInt32BE(crc32(Buffer.concat([name, data])), 8 + data.length); return out; }
function png(pixels) {
  const raw = Buffer.alloc(height * (1 + width * 4));
  for (let y = 0; y < height; y++) { const row = y * (1 + width * 4); raw[row] = 0; pixels.copy(raw, row + 1, y * width * 4, (y + 1) * width * 4); }
  const ihdr = Buffer.alloc(13); ihdr.writeUInt32BE(width, 0); ihdr.writeUInt32BE(height, 4); ihdr[8] = 8; ihdr[9] = 6;
  return Buffer.concat([Buffer.from([137,80,78,71,13,10,26,10]), chunk('IHDR', ihdr), chunk('IDAT', zlib.deflateSync(raw)), chunk('IEND', Buffer.alloc(0))]);
}
function hex(h) { return [parseInt(h.slice(1,3),16),parseInt(h.slice(3,5),16),parseInt(h.slice(5,7),16)]; }
function mix(a,b,t) { return a.map((v,i)=>Math.round(v*(1-t)+b[i]*t)); }
function make(category, variant) {
  const pixels = Buffer.alloc(width * height * 4);
  const set = (x,y,c) => { if(x<0||y<0||x>=width||y>=height)return; const i=(y*width+x)*4; pixels[i]=c[0];pixels[i+1]=c[1];pixels[i+2]=c[2];pixels[i+3]=255; };
  const base = (y, top, bottom, split=1) => mix(top,bottom,Math.min(1,y/(height*split)));
  for (let y=0;y<height;y++) for(let x=0;x<width;x++) {
    let c;
    if(category==='senja') c = y>218 ? hex('#351915') : base(y,hex('#ffbf69'),hex('#e84b29'),0.88);
    else if(category==='laut') c = y<88 ? base(y,hex('#9ae4ff'),hex('#f4fbff'),0.35) : base(y-88,hex('#168bd0'),hex('#075092'),0.72);
    else c = base(y,hex('#77bd53'),hex('#236537'),0.8);
    const noise=((x*17+y*29+variant*13)%9)-4;
    c=c.map(v=>Math.max(0,Math.min(255,v+noise)));
    set(x,y,c);
  }
  const circle=(cx,cy,r,c)=>{for(let y=cy-r;y<=cy+r;y++)for(let x=cx-r;x<=cx+r;x++)if((x-cx)**2+(y-cy)**2<=r*r)set(x,y,c);};
  const line=(x1,y1,x2,y2,c,thick=2)=>{const steps=Math.max(Math.abs(x2-x1),Math.abs(y2-y1));for(let i=0;i<=steps;i++){const x=Math.round(x1+(x2-x1)*i/steps),y=Math.round(y1+(y2-y1)*i/steps);for(let dy=-thick;dy<=thick;dy++)for(let dx=-thick;dx<=thick;dx++)set(x+dx,y+dy,c);}};
  const triangle=(ax,ay,bx,by,cx,cy,c)=>{const minX=Math.min(ax,bx,cx),maxX=Math.max(ax,bx,cx),minY=Math.min(ay,by,cy),maxY=Math.max(ay,by,cy);const sign=(px,py,x1,y1,x2,y2)=>(px-x2)*(y1-y2)-(x1-x2)*(py-y2);for(let y=minY;y<=maxY;y++)for(let x=minX;x<=maxX;x++){const d1=sign(x,y,ax,ay,bx,by),d2=sign(x,y,bx,by,cx,cy),d3=sign(x,y,cx,cy,ax,ay);if(!((d1<0||d2<0||d3<0)&&(d1>0||d2>0||d3>0)))set(x,y,c);}};
  if(category==='senja') {
    circle(90+variant*24,154-variant*6,39,hex('#ffe56b'));
    for(let y=220;y<height;y++)for(let x=0;x<width;x++)set(x,y,hex(y>238?'#2b1715':'#672a1d'));
    line(0,220,255,220,hex('#f28b3e'),2);
  } else if(category==='laut') {
    for(let y=84;y<92;y++)for(let x=0;x<width;x++)set(x,y,hex('#f0fdff'));
    for(let row=0;row<5;row++){const yy=126+row*25+variant*2;for(let x=8;x<250;x++){const wave=yy+Math.round(3*Math.sin((x+variant*21)/19));set(x,wave,hex(row%2?'#84d7f2':'#c8f1fa'));set(x,wave+1,hex(row%2?'#84d7f2':'#c8f1fa'));}}
  } else if(category==='hutan') {
    const centers=[30,73,119,167,219];for(let i=0;i<centers.length;i++){const cx=centers[i]+(variant%2)*5, top=24+(i%3)*10;triangle(cx,top,cx-42,206,cx+42,206,hex(i%2?'#185638':'#145033'));triangle(cx,top+45,cx-33,226,cx+33,226,hex(i%2?'#287143':'#1c633b'));for(let y=205;y<256;y++)for(let x=cx-5;x<cx+6;x++)set(x,y,hex('#704923'));}
  } else {
    const centers=[[48,90],[123,75],[194,105],[76,176],[164,181],[222,192]];
    for(const [cx0,cy0] of centers){const cx=cx0+(variant-1)*3,cy=cy0+(variant%2)*4;line(cx,cy+8,cx-4,cy+58,hex('#2b8347'),2);for(let p=0;p<8;p++){const a=p*Math.PI/4;circle(Math.round(cx+Math.cos(a)*17),Math.round(cy+Math.sin(a)*17),8,hex(p%2?'#ffd744':'#ffc928'));}circle(cx,cy,8,hex('#a85f1d'));}
  }
  return png(pixels);
}
const categories=[['senja','Senja di Pantai','Matahari terbenam berwarna oranye'],['laut','Laut Biru','Pemandangan laut berwarna biru'],['hutan','Hutan Pinus','Pepohonan hijau di hutan'],['bunga','Bunga Kuning','Taman bunga matahari']];
const dataDir=path.join(root,'python-cbir','dataset'), queryDir=path.join(root,'python-cbir','query_samples'), storageDir=path.join(root,'storage','app','public','images');
fs.mkdirSync(dataDir,{recursive:true});fs.mkdirSync(queryDir,{recursive:true});fs.mkdirSync(storageDir,{recursive:true});
const manifest=[];
for(const [category,label,description] of categories){for(let i=1;i<=3;i++){const file=`${category}_${String(i).padStart(2,'0')}.png`;const buffer=make(category,i);fs.writeFileSync(path.join(dataDir,file),buffer);fs.writeFileSync(path.join(storageDir,file),buffer);manifest.push({file,name:`${label} ${i}`,description,category});}}
for(const [category] of categories)fs.writeFileSync(path.join(queryDir,`${category}_query.png`),make(category,4));
fs.writeFileSync(path.join(root,'database','seeders','dataset.json'),JSON.stringify(manifest,null,2));
console.log(`Dataset dibuat: ${manifest.length} gambar (4 kategori x 3), 4 query, ukuran ${width}x${height}.`);
