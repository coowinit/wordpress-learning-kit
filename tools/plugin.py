from pathlib import Path
from io import BytesIO
from zipfile import ZipFile,ZipInfo,ZIP_DEFLATED
root=Path(__file__).resolve().parents[1]

def archive(files):
    data=BytesIO()
    with ZipFile(data,'w') as z:
        for name,content in sorted(files.items()):
            attr=ZipInfo(name,(2026,12,29,0,0,0))
            attr.external_attr=0o100644<<16
            z.writestr(attr,content,compress_type=ZIP_DEFLATED)
    return data.getvalue()

def plugin():
    src=sorted((root/'snippets').glob('B*/*.*'))
    files={'wpl-business/'+p.name:p.read_bytes() for p in src}
    assert len(files)==len(src)==34
    imports="\n".join(f"require_once __DIR__ . '/{p.name}';" for p in src if p.suffix=='.php')
    main=(root/'templates/wpl-business.php').read_text(encoding='utf8')
    files['wpl-business/wpl-business.php']=main.replace('// @modules',imports).encode()
    return archive(files)

if __name__=='__main__':
    (root/'examples/wpl-business.zip').write_bytes(plugin())
