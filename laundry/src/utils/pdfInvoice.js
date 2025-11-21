const PDFDocument = require('pdfkit');
const fs = require('fs');
async function generateInvoice(order, path){
    return new Promise((resolve,reject)=>{
        const doc = new PDFDocument();
        doc.pipe(fs.createWriteStream(path));
        doc.fontSize(20).text('Invoice - '+order.orderCode);
        doc.text('Price: '+order.price);
        doc.end();
        doc.on('finish', ()=> resolve(path));
    });
}
module.exports = { generateInvoice };
