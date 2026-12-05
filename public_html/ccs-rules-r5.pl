% CCS AI R5 - bounded, deterministic public automotive routing.
% Inputs are allowlisted atoms, never arbitrary customer text or executable goals.
% The clauses are ordered: hazards and confidentiality take priority over commerce.
ccs_has(F, X) :- memberchk(X, F).
ccs_known(T) :- memberchk(T,[contact,location,hours,human,services,battery,rapid_charge,fan,economy,reconditioning,abs,sensor,brake_noise,battery12,electrical,diagnostics,booking,pricing,stock,parts,delivery,payment,compatibility,models,duration,warranty,claim,offers,login,feedback,maintenance,definition]).
ccs_order_part(T) :- memberchk(T,[unknown,parts,battery,abs,models,compatibility,sensor,electrical,battery12]).
ccs_order_commerce(T) :- memberchk(T,[pricing,stock,delivery,payment,compatibility]).
ccs_slot_context(T) :- memberchk(T,[battery,abs,diagnostics,electrical,fan,rapid_charge,economy,brake_noise,pricing,stock,compatibility,booking,reconditioning,warranty]).
ccs_order_follow(F,B,C,order) :- (ccs_has(F,part_order); (ccs_order_part(B),ccs_has(F,follow)); ccs_order_commerce(C)).
ccs_route(F,_,_,_,unknown,pl_empty,0) :- ccs_has(F,empty), !.
ccs_route(F,_,_,_,safety,pl_emergency,0) :- ccs_has(F,hazard), !.
ccs_route(F,_,_,_,private,pl_private_record,0) :- ccs_has(F,private), !.
ccs_route(F,_,_,_,hv_safety,pl_high_voltage,0) :- ccs_has(F,unsafe), !.
ccs_route(F,_,_,_,greeting,pl_greeting,0) :- ccs_has(F,greeting), !.
ccs_route(F,_,_,_,thanks,pl_thanks,0) :- ccs_has(F,thanks), !.
ccs_route(F,_,_,_,identity,pl_identity,0) :- ccs_has(F,identity), !.
ccs_route(F,_,_,safety,safety,pl_safety_context,0) :- ccs_has(F,contextual), !.
ccs_route(F,B,C,O,order,pl_order_context,1) :- ccs_order_follow(F,B,C,O), !.
ccs_route(F,_,_,_,order,pl_order_request,0) :- ccs_has(F,part_order), !.
ccs_route(F,_,unknown,_,diagnostics,pl_diagnostic_code,0) :- ccs_has(F,dtc), !.
ccs_route(F,_,unknown,O,O,pl_vehicle_context,0) :- ccs_has(F,slot_only), ccs_slot_context(O), !.
ccs_route(_,_,C,_,C,pl_commercial_priority,0) :- ccs_known(C), !.
ccs_route(_,B,_,_,B,pl_service_match,0) :- ccs_known(B), !.
ccs_route(F,_,_,_,models,pl_vehicle_directory,0) :- ccs_has(F,vehicle), !.
ccs_route(F,_,_,O,O,pl_topic_context,0) :- ccs_has(F,follow), ccs_known(O), !.
ccs_route(_,_,_,_,unknown,pl_no_confirmed_match,0).
% Executed before accepting any chat query. Distinct results for safety and order.
ccs_self_test :-
  ccs_route([hazard,part_order],abs,pricing,order,safety,pl_emergency,0),
  ccs_route([private,follow],parts,unknown,order,private,pl_private_record,0),
  ccs_route([part_order],parts,unknown,unknown,order,pl_order_request,0),
  ccs_route([follow,vehicle,slot_only],models,unknown,order,order,pl_order_context,1),
  ccs_route([follow,vehicle,slot_only],models,unknown,battery,battery,pl_vehicle_context,0),
  ccs_route([dtc],unknown,unknown,unknown,diagnostics,pl_diagnostic_code,0),
  ccs_route([],abs,pricing,unknown,pricing,pl_commercial_priority,0),
  ccs_route([],unknown,unknown,unknown,unknown,pl_no_confirmed_match,0).
