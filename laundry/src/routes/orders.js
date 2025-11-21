const express = require('express');
const router = express.Router();
const { Order } = require('../models');
const { sendWhatsapp } = require('../services/whatsapp');

router.post('/', async (req,res)=>{
    const payload = { orderCode: 'LND-'+Date.now(), ...req.body };
    const order = await Order.create(payload);
    // send WA stub
    await sendWhatsapp(req.body.phone || '628000', `Order received: ${order.orderCode}`);
    res.status(201).json(order);
});

router.get('/', async (req,res)=>{
    const orders = await Order.findAll();
    res.json(orders);
});

module.exports = router;
