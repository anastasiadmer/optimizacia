import asyncio,json,itertools
from datetime import datetime,timezone
from websockets.asyncio.server import serve
from websockets.exceptions import ConnectionClosed
clients={}; ids=itertools.count(1)
async def handler(ws):
    clients[ws]=next(ids)
    try:
        await ws.send(json.dumps({'type':'system','id':clients[ws],'text':'Соединение установлено'},ensure_ascii=False))
        async for message in ws:
            if not isinstance(message,str) or not message.strip() or len(message.encode())>2048:
                await ws.send(json.dumps({'type':'error','text':'Недопустимое сообщение'},ensure_ascii=False));continue
            payload=json.dumps({'type':'chat','id':clients[ws],'text':message,'time':datetime.now(timezone.utc).isoformat()},ensure_ascii=False)
            results=await asyncio.gather(*(client.send(payload) for client in tuple(clients)),return_exceptions=True)
    except ConnectionClosed:
        pass
    finally:
        clients.pop(ws,None)
async def main():
    async with serve(handler,'127.0.0.1',8089,max_size=2048,origins=[None,'http://127.0.0.1:8090','http://localhost:8090'],ping_interval=30):
        await asyncio.Future()
if __name__=='__main__': asyncio.run(main())
