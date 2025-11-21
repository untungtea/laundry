const axios = require('axios');
async function sendWhatsapp(phone, message){
    const token = process.env.WA_TOKEN; const phoneId = process.env.WA_PHONE_ID;
    if(!token || !phoneId) return null;
    const url = `https://graph.facebook.com/v16.0/${phoneId}/messages`;
    try{
        const res = await axios.post(url, { messaging_product: 'whatsapp', to: phone, type: 'text', text: { body: message } }, { headers: { Authorization: `Bearer ${token}` } });
        return res.data;
    }catch(e){ return null; }
}
module.exports = { sendWhatsapp };
